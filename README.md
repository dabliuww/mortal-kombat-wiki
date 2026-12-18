# Mortal Kombat Wiki

![Laravel](https://img.shields.io/badge/Laravel-13-red)
![PHP](https://img.shields.io/badge/PHP-8.5-blue)
![SQLite](https://img.shields.io/badge/Database-SQLite-blue)
![Status](https://img.shields.io/badge/Status-Concluído-green)

## Sobre o projeto

A Mortal Kombat Wiki é uma enciclopédia digital interativa desenvolvida como projeto final escolar.

Seu objetivo é reunir informações sobre os personagens, jogos, histórias e reinos do universo de Mortal Kombat, oferecendo uma plataforma de consulta e participação da comunidade.

O projeto aplica conhecimentos de desenvolvimento web, programação, banco de dados, autenticação e gerenciamento de conteúdo.

## Integrantes

| Nome | Número |
| --- | --- |
| Pedro Felipe | 37 |
| Luiz Miguel | 28 |

## Principais funcionalidades

### Área pública

- Página inicial temática.
- Catálogo interativo com 13 personagens.
- Perfis individuais com biografias, histórias e habilidades.
- Catálogo com 9 jogos.
- Informações sobre 7 reinos.
- Sistema de pesquisa global com sugestões.
- Interface responsiva e identidade visual personalizada.

### Área do usuário

- Cadastro e login.
- Perfil com foto personalizada.
- Sistema de favoritos.
- Publicação, edição e exclusão de comentários.
- Envio de sugestões e contribuições.
- Acompanhamento das contribuições enviadas.

### Área administrativa

- Painel administrativo.
- Gerenciamento de usuários e permissões.
- Moderação de comentários.
- Aprovação e recusa de contribuições.
- Cadastro, edição e exclusão de conteúdo.
- Personalização das informações e cores dos personagens.

## Tecnologias utilizadas

| Tecnologia | Finalidade |
| --- | --- |
| PHP | Desenvolvimento back-end |
| Laravel 13 | Framework principal |
| Blade | Templates |
| HTML5 | Estrutura das páginas |
| CSS3 | Estilização |
| JavaScript | Interatividade |
| Tailwind CSS | Estilização de componentes |
| Livewire | Componentes dinâmicos |
| Flux UI | Componentes de interface |
| Laravel Fortify | Autenticação |
| SQLite | Banco de dados |
| Vite | Compilação do front-end |
| Composer | Dependências PHP |
| NPM | Dependências JavaScript |
| Git e GitHub | Versionamento |

## Pré-requisitos

Versões de referência do ambiente de desenvolvimento:

- PHP 8.5
- Composer 2
- Node.js 24
- NPM 11
- Git
- Navegador atualizado

O PHP deve possuir as extensões exigidas pelo Laravel, incluindo PDO, PDO SQLite, SQLite3, OpenSSL, Mbstring, XML, DOM, Ctype, Fileinfo e Tokenizer.

Não é necessário instalar MySQL, pois o projeto utiliza SQLite.

## Como rodar o projeto

As instruções abaixo utilizam o Windows PowerShell.

### 1. Clonar o repositório

```powershell
git clone https://github.com/dabliuww/mortal-kombat-wiki.git
cd mortal-kombat-wiki
```

### 2. Instalar as dependências PHP

```powershell
composer install
```

### 3. Instalar as dependências JavaScript

```powershell
npm.cmd ci
```

### 4. Configurar o ambiente

```powershell
Copy-Item .env.example .env
php artisan key:generate
```

Verifique se o arquivo .env possui:

```env
DB_CONNECTION=sqlite
```

### 5. Preparar o banco de dados

```powershell
if (!(Test-Path database/database.sqlite)) {
    New-Item -ItemType File database/database.sqlite
}
```

Execute as migrations e o seeder:

```powershell
php artisan migrate --seed
```

O conteúdo inicial da Wiki será carregado automaticamente.

### 6. Configurar o armazenamento

```powershell
php artisan storage:link
```

### 7. Compilar os recursos front-end

```powershell
npm.cmd run build
```

### 8. Iniciar a aplicação

```powershell
php artisan serve
```

Acesse pelo navegador:

http://127.0.0.1:8000

Mantenha o terminal aberto durante a utilização.

No Linux ou macOS, utilize npm no lugar de npm.cmd e cp no lugar de Copy-Item.

## Acesso administrativo

Para testar a área administrativa em uma instalação local:

1. Crie uma conta pelo formulário de cadastro.
2. Abra outro terminal na pasta do projeto.
3. Execute:

```powershell
php artisan tinker
```

4. Substitua o e-mail abaixo pelo e-mail da conta criada:

```php
App\Models\User::where('email', 'seu-email@exemplo.com')->update(['role' => 'admin']);
```

5. Digite exit para sair do Tinker.
6. Entre novamente na conta e acesse:

http://127.0.0.1:8000/admin

Esse procedimento é destinado exclusivamente ao responsável pela instalação local.

## Estrutura do projeto

```text
mortal-kombat-wiki/
|-- app/
|   |-- Http/
|   |-- Models/
|-- bootstrap/
|-- config/
|-- database/
|   |-- migrations/
|   |-- seeders/
|-- public/
|   |-- imagens/
|-- resources/
|   |-- views/
|   |-- css/
|   |-- js/
|-- routes/
|-- storage/
|-- tests/
|-- .env.example
|-- composer.json
|-- package.json
|-- README.md
```

## Banco de dados

O projeto utiliza migrations para estruturar o banco de dados e seeders para importar o conteúdo inicial.

Principais entidades:

- Usuários.
- Personagens.
- Jogos.
- Reinos.
- Favoritos.
- Comentários.
- Contribuições.

Dados pessoais, senhas e contas utilizadas durante o desenvolvimento não fazem parte do conteúdo inicial.

## Considerações finais

Projeto desenvolvido para fins educacionais, sem finalidade comercial.

A Mortal Kombat Wiki é uma enciclopédia não oficial, sem vínculo com os proprietários da franquia.

Os personagens, marcas e imagens pertencem aos respectivos detentores de direitos autorais.

Algumas imagens externas dependem de conexão com a internet.
