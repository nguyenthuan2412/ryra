<?php

namespace Ryra\Core\Server\Command;

use Ryra\Core\Console\Attributes\AsCommand;
use Ryra\Core\Contracts\Container\Container;
use Ryra\Core\Console\Attributes\Option;
use Ryra\Core\Process\Facade\Process;
use Ryra\Core\Container\Inject;
use Ryra\Core\Console\Command;
use Ryra\Core\App;

#[AsCommand(
    name: 'start:serve',
    description: 'Khởi tạo server application'
)]
class StartServerCommand extends Command
{
    #[Inject()]
    protected Container $app;

    #[Option('Theo dõi sự thay đổi của file và reload lại application.', 'W')]
    protected bool $watch = false;

    public bool $runInCoroutine = false;

    public function handle(): void
    {
        $driver = config('app.swoole.default');
        $class = config("app.swoole.server.$driver.driver");
        $server = new $class($this->app, config("app.swoole.server.$driver"));
        $this->app->singleton('server', static fn () => $server);

        if ($this->watch) {
            $watcher = Process::path(join_paths(App::root(), 'core'))
                ->forever()
                ->start('php watcher.php');
        }

        $this->app->get('server')->start();
    }
}