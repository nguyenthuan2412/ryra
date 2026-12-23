<p align="center">
  <a href="https://ryra.cloud" target="_blank"><img src=".github/logo.svg" width="236" alt="Ryra"></a>
</p>

<p align="center">
  <a href="https://ryra.cloud"><img src="https://img.shields.io/badge/docs-ryra.cloud-dc1f45" alt="Documentation"></a>
  <a href="https://packagist.org/packages/ryra/ryra"><img src="https://img.shields.io/badge/packagist-ryra%2Fryra-f28d1a" alt="Packagist"></a>
  <img src="https://img.shields.io/badge/php-%3E%3D8.5-777bb4" alt="PHP 8.5+">
  <img src="https://img.shields.io/badge/swoole-%3E%3D6.2-0f6db0" alt="Swoole 6.2+">
  <img src="https://img.shields.io/badge/license-MIT-2ea44f" alt="License: MIT">
</p>

## About Ryra

Ryra is a high-performance PHP framework for APIs and backend services, built on [Swoole](https://wiki.swoole.com/en/). Your application boots once, stays in memory and serves many requests at the same time, with database, cache and HTTP calls running on coroutines.

You still write plain, readable PHP. Ryra takes care of the rest:

- [Attribute routing](https://ryra.cloud/en/docs/routing): routes, groups and middleware declared directly on your controllers.
- [Modules](https://ryra.cloud/en/docs/modules): every feature in its own folder, discovered automatically.
- [A service container](https://ryra.cloud/en/docs/container) with singleton, scoped and transient lifetimes.
- [Validated DTOs](https://ryra.cloud/en/docs/validation): input is checked before your code runs.
- [An ORM and query builder](https://ryra.cloud/en/docs/database) with relations, casts and pagination.
- [Queues](https://ryra.cloud/en/docs/queues), [events](https://ryra.cloud/en/docs/events), [cache](https://ryra.cloud/en/docs/cache) and [mail](https://ryra.cloud/en/docs/mail).
- Realtime with [WebSockets, Socket.IO](https://ryra.cloud/en/docs/websockets) and [gRPC](https://ryra.cloud/en/docs/grpc).
- [AI integrations](https://ryra.cloud/en/docs/ai) for OpenAI, Claude and Gemini, with streaming and tool calling.

## Getting Started

Ryra requires PHP 8.5+ with the `swoole` (6.2+), `mbstring`, `ffi`, `intl`, `zip` and `pdo_mysql` extensions, and Composer 2.

```bash
composer create-project ryra/ryra my-app dev-main
cd my-app
php ryra serve --watch
```

Open [http://localhost:9090/example](http://localhost:9090/example) to see the example module. Ryra has no stable release yet, so keep `dev-main` at the end of the command.

## A Quick Look

```php
#[Group(prefix: 'example', name: 'example.')]
class ExampleController
{
    public function __construct(protected GreetingService $greeting) {}

    // GET /example/hello/{name}
    #[Get(uri: 'hello/{name}', name: 'hello')]
    public function hello(string $name): JsonResponse
    {
        return Response::json(['message' => $this->greeting->greet($name)]);
    }

    // POST /example/greet: the DTO is validated before the method runs
    #[Post(uri: 'greet', name: 'greet')]
    public function greet(GreetDTO $dto): JsonResponse
    {
        return Response::json(['message' => $this->greeting->greet($dto->name)]);
    }
}
```

This controller ships in [`modules/example`](modules/example). Copy that folder to start your own module.

## Learning Ryra

The [Ryra documentation](https://ryra.cloud) is available in [English](https://ryra.cloud/en/docs), [Tiếng Việt](https://ryra.cloud/vi/docs), [简体中文](https://ryra.cloud/zh/docs) and [日本語](https://ryra.cloud/ja/docs). Start with [First Steps](https://ryra.cloud/en/docs/first-steps), which builds a small API one step at a time, then follow the guide in order.

News and release notes are published on the [Ryra blog](https://ryra.cloud/en/blog).

## Contributing

Contributions are welcome. Please [open an issue](https://github.com/nguyenthuan2412/ryra/issues) to report a bug or discuss a change before sending a pull request.

The framework itself lives in [ryra/core](https://github.com/nguyenthuan2412/ryra-core). This repository is the application skeleton used by `composer create-project`.

## Security Vulnerabilities

If you discover a security vulnerability in Ryra, please report it privately through [GitHub security advisories](https://github.com/nguyenthuan2412/ryra/security/advisories/new) instead of opening a public issue.

## License

Ryra is open-source software licensed under the [MIT license](https://opensource.org/licenses/MIT).
