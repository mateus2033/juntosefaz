# juntosefaz

API REST de produtos e pagamentos. Permite cadastrar usuários, gerenciar produtos e criar transações (PIX ou cartão de crédito) pelo gateway JuntoSeFaz, sem duplicar cobranças.

## Tecnologias e arquitetura

PHP 8.5.13, Slim 4, PHP-DI, Eloquent, Phinx, JWT, Guzzle, swagger-php, MySQL 8 e Docker (nginx + php-fpm).

Arquitetura em camadas: `Rota → Middleware → Controller → FormRequest → Service → Repository/Model`.

## Instalação e execução

Requer Docker com Docker Compose.

```bash
docker compose up --build -d
```

Ao subir, o container instala as dependências do Composer e executa as migrations automaticamente. Aguarde a conclusão (`docker compose logs -f api`). Para criar os produtos de exemplo, na primeira execução:

```bash
docker compose exec api composer seed
```

API em http://localhost:8082 e MySQL em `127.0.0.1:3307` (banco `juntosefaz`).

## Variáveis de ambiente

Preencha o `Api/.env` a partir do `Api/.env.example`:

```dotenv
DB_CONNECTION=mysql
DB_HOST=db
DB_PORT=3306
DB_DATABASE=juntosefaz
DB_USERNAME=juntosefaz
DB_PASSWORD=

JWT_SECRET=
JWT_TTL=7200

GATEWAY_URL=https://www.juntosefaz.com.br/gateway/api/v1/
GATEWAY_TOKEN=
```

- `DB_*`: no Docker, valem os valores do `compose.yml`.
- `JWT_SECRET`: mínimo de 32 caracteres.
- `GATEWAY_TOKEN`: token fornecido pelo gateway.

## Integração e fluxo de pagamento

Integração escolhida: **JuntoSeFaz Gateway**.

1. O cliente envia `POST /transaction/store` com `product_id`, `quantity`, `method` (`pix` ou `credit_card`) e `idempotency_key`.
2. A API calcula o valor e grava a transação como `pending`.
3. A API envia o pagamento ao gateway e valida a resposta.
4. A transação é atualizada para `pending`, `approved` ou `declined`.

Reenviar a mesma chave não duplica a transação. Se o gateway falhar, a API retorna `502` e o reenvio tenta novamente.

## Swagger e teste local

Acesse http://localhost:8082/docs.

1. Cadastre-se em `/auth/register`.
2. Faça login em `/auth/login` e copie o `token`.
3. Clique em **Authorize**, cole o token e teste as rotas.

A listagem de produtos aceita `page`, `per_page` e `search`, que busca por parte do nome ou pelo preço exato:

```
GET /product?search=mouse
GET /product?search=89,90
```

## Testes automatizados

Testes de produtos e transações com PHPUnit. Eles usam SQLite em memória e simulam o gateway, sem alterar o banco local.

```bash
docker compose exec api composer test
```

## Uso de inteligência artificial

Um assistente de IA apoiou o desenvolvimento na criação dos testes, na documentação Swagger, na limpeza do código e na redação deste README.

## API hospedada

Não há versão hospedada.
