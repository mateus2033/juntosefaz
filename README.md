# juntosefaz

Estrutura inicial de API REST — PHP 8.5.13, Slim 4, PHP-DI, Eloquent, Phinx, Docker (nginx + php-fpm + MySQL 8).

## Estado atual

O projeto tem a estrutura de pastas e o ambiente Docker, ainda sem classes. A API **não responde** até que existam:

- `Container\MyContainer` (`Api/container/MyContainer.php`), usado por `public/index.php`
- `Source\Helpers\ManipuladorErros` e `Source\Middleware\RemoverBarraFinalMiddleware`, usados por `public/index.php`

## Ambiente

```bash
docker compose up --build -d
```

- API: http://localhost:8082
- MySQL: `127.0.0.1:3307`, banco `juntosefaz`
