<?php

namespace Ryra\Core\Messenger\Command;

use Symfony\Component\Console\Attribute\AsCommand;
use Symfony\Component\Console\Attribute\Option;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Style\SymfonyStyle;
use Ryra\Core\Messenger\Handler\MessageHandlerResolverInterface;
use Ryra\Core\Messenger\Transport\TransportFactory;
use Ryra\Core\Contracts\Config\Repository;
use Ryra\Core\Messenger\Worker;
use Ryra\Core\Container\Inject;

/**
 * php ryra messenger:consume [--workers=4] [--connection=amqp] [--queue=a --queue=b] [--concurrency=1]
 *
 *  --workers     : số TIẾN TRÌNH worker (mặc định 1). Mỗi tiến trình có kết nối riêng, nhận và chạy job của riêng nó;
 *                  tiến trình chết thì được bật lại (Swoole Process Pool).
 *  --concurrency : số job MỘT worker chạy cùng lúc (mặc định 1 = mỗi worker một job).
 *  --connection  : kết nối trong config/messenger.php (mặc định messenger.default).
 *  --queue       : queue cần nghe, lặp lại để nghe nhiều queue (mặc định queue của kết nối).
 */
#[AsCommand(
    name: 'messenger:consume',
    description: 'Lấy và xử lý message từ queue'
)]
class ConsumeMessagesCommand extends Command
{
    #[Inject()]
    private Repository $config;

    #[Inject()]
    private TransportFactory $transportFactory;

    #[Inject()]
    private MessageHandlerResolverInterface $handlerResolver;

    public function __invoke(
        SymfonyStyle $io,
        #[Option('Số tiến trình worker')] int $workers = 1,
        #[Option('Kết nối trong config/messenger.php (mặc định messenger.default)')] string $connection = '',
        #[Option('Queue cần nghe (lặp lại để nghe nhiều queue)')] array $queue = [],
        #[Option('Số job một worker chạy cùng lúc')] int $concurrency = 1,
    ): int {
        $connection = $connection !== '' ? $connection : (string) $this->config->get('messenger.default');
        $settings = (array) $this->config->get("messenger.connections.{$connection}", []);
        if ($settings === []) {
            $io->error("Không có kết nối \"{$connection}\" trong config/messenger.php.");

            return Command::FAILURE;
        }
        $queues = array_values(array_filter($queue)) ?: array_values(array_filter([(string) ($settings['queue'] ?? '')]));
        $workers = max(1, $workers);
        $concurrency = max(1, $concurrency);

        $io->writeln("<info>Messenger</info> kết nối <comment>{$connection}</comment>, queue <comment>"
            . (implode(', ', $queues) ?: 'mặc định') . "</comment>, <comment>{$workers}</comment> worker × <comment>{$concurrency}</comment> job. Ctrl+C để dừng.");

        $consume = function (?\Swoole\Process\Pool $pool = null) use ($connection, $queues, $concurrency) {
            // Mỗi tiến trình tự tạo transport (socket không dùng chung được giữa các tiến trình).
            $transport = $this->transportFactory->createTransport($connection);
            $worker = new Worker($transport, $this->handlerResolver, $concurrency, $queues);
            if ($pool !== null) {
                // Pool giữ SIGTERM: khi pool dừng, workerRunning = false -> worker xử lý nốt job đang chạy rồi thoát.
                $worker->stopWhen(fn () => !$pool->workerRunning);
            }
            $worker->run();
        };

        if ($workers === 1) {
            $consume();

            return Command::SUCCESS;
        }

        $pool = new \Swoole\Process\Pool($workers, SWOOLE_IPC_NONE, 0, true);
        $pool->on('WorkerStart', function (\Swoole\Process\Pool $pool, int $id) use ($consume, $io) {
            \Swoole\Runtime::enableCoroutine(SWOOLE_HOOK_ALL);
            @cli_set_process_title('php ryra messenger:consume worker #' . $id);
            $io->writeln("  worker <comment>#{$id}</comment> (pid " . getmypid() . ') đã chạy');
            $consume($pool);
        });
        $pool->start();

        return Command::SUCCESS;
    }
}
