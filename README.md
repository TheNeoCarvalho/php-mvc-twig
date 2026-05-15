## PHP MVC + Twig

Projeto MVC em PHP com roteamento próprio, camada de model e renderização de views com Twig.

## Instalação

Clone o repositório (ou baixe o `.zip`) e instale as dependências:

```bash
composer install
```

## Estrutura principal

- `public/`: ponto de entrada da aplicação (`index.php`).
- `core/`: classes base (Controller, Router, Request, Model, Database).
- `src/controllers/`: controllers da aplicação.
- `src/models/`: models da aplicação.
- `src/views/`: templates de páginas, layouts e parciais.
- `src/routes.php`: definição de rotas.
- `src/Config.php`: configurações gerais.

## Configuração

As configurações de banco e URL ficam em `src/Config.php`.

Ajuste a constante `BASE_DIR` para a pasta pública do projeto:

```php
const BASE_DIR = '/nome-do-projeto/public';
```

Exemplo para este repositório:

```php
const BASE_DIR = '/php-mvc-twig/public';
```

## Renderização com Twig (com fallback)

O `core/Controller.php` está configurado para:

- procurar primeiro um template Twig em `src/views/pages/<view>.twig`;
- se não encontrar, usar fallback para a view PHP legada em `src/views/pages/<view>.php`.

Isso permite migração gradual de telas para Twig sem quebrar o fluxo atual.

## Convenções de templates

- Layout base: `src/views/layouts/base.twig`
- Parciais: `src/views/partials/*.twig`
- Páginas: `src/views/pages/*.twig`

Nos controllers, continue usando normalmente:

```php
$this->render('home', ['nome' => 'Manoel']);
```

O nome `home` resolve para `src/views/pages/home.twig` (ou `home.php` no fallback).

## Variáveis disponíveis nas views

- dados enviados no `render(...)` (ex.: `nome`, `usuarios`, `contato`);
- `base`: URL base montada pelo controller, útil para links e actions de formulário.

Exemplo:

```twig
<a href="{{ base }}/usuarios/criar">Criar usuário</a>
```

## Uso

Configure seu servidor local para apontar para a pasta `public/`.

Ao iniciar o projeto, acesse as rotas no navegador, por exemplo:

- `/`
- `/sobre`
- `/contato`
- `/usuarios`

## Modelo de Model

```php
<?php
namespace src\models;

use \core\Model;

class Usuario extends Model {
}
```
