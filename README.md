# Mortal Kombat Wiki

![Laravel](https://img.shields.io/badge/Laravel-13-FF2D20?logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.5-777BB4?logo=php&logoColor=white)
![SQLite](https://img.shields.io/badge/SQLite-Database-003B57?logo=sqlite&logoColor=white)
![Livewire](https://img.shields.io/badge/Livewire-4-FB70A9?logo=livewire&logoColor=white)
![Tests](https://github.com/dabliuww/mortal-kombat-wiki/actions/workflows/tests.yml/badge.svg?branch=main)
![Status](https://img.shields.io/badge/Status-Concluído-brightgreen)

> [!IMPORTANT]
> **Aviso legal — Projeto educacional**
>
> A Mortal Kombat Wiki é um projeto escolar, não oficial, desenvolvido exclusivamente para fins educacionais e sem finalidade comercial.
>
> Este projeto não possui vínculo, patrocínio ou associação oficial com a NetherRealm Studios, Warner Bros. Games ou outros proprietários da franquia.
>
> Os personagens, marcas, imagens e demais elementos relacionados a Mortal Kombat pertencem aos seus respectivos detentores de direitos.
>
> A finalidade educacional do projeto não implica autorização de uso ou transferência de direitos autorais.

## 📖 Sobre o projeto

A **Mortal Kombat Wiki** é uma enciclopédia digital interativa desenvolvida como projeto final escolar, com o objetivo de reunir e organizar informações sobre o universo da franquia Mortal Kombat.

Além de oferecer um ambiente de consulta sobre personagens, jogos, histórias e reinos, a plataforma permite que usuários cadastrados interajam com o conteúdo, publiquem comentários, adicionem favoritos e enviem contribuições para a comunidade.

O sistema também conta com uma área administrativa responsável pelo gerenciamento de conteúdo, usuários e moderação das interações.

O projeto foi desenvolvido aplicando conhecimentos de programação, desenvolvimento web, banco de dados, autenticação, segurança, design de interfaces e versionamento de código.

## 👥 Integrantes

| Integrante | Número |
| --- | --- |
| Pedro Felipe | 37 |
| Luiz Miguel | 28 |

## ✨ Principais funcionalidades

### Área pública

- Página inicial temática com identidade visual própria.
- Catálogo interativo com 13 personagens.
- Perfis individuais com biografias, histórias, habilidades e informações complementares.
- Identidade visual personalizada para cada personagem.
- Catálogo com 9 jogos da franquia.
- Informações sobre 7 reinos.
- Sistema de pesquisa global com sugestões dinâmicas.
- Interface responsiva e navegação intuitiva.

### Área do usuário

- Cadastro e autenticação de usuários.
- Recuperação de senha.
- Perfil com foto personalizada.
- Painel individual do usuário.
- Sistema de favoritos para personagens e jogos.
- Publicação, edição e exclusão dos próprios comentários.
- Envio de sugestões, correções e propostas de novos conteúdos.
- Acompanhamento do status das contribuições enviadas.

### Área administrativa

- Painel administrativo centralizado.
- Gerenciamento de usuários e permissões.
- Moderação de comentários.
- Análise, aprovação e recusa de contribuições.
- Cadastro, edição e exclusão de conteúdo.
- Gerenciamento de personagens, jogos e reinos.
- Personalização das informações e cores dos personagens.
- Controle de acesso baseado nas permissões do usuário.

## 📊 Conteúdo inicial

| Categoria | Quantidade |
| --- | ---: |
| Personagens | 13 |
| Jogos | 9 |
| Reinos | 7 |
| **Total de registros** | **29** |

O conteúdo é importado automaticamente durante a configuração inicial do banco de dados.

## 🛠️ Tecnologias utilizadas

| Tecnologia | Finalidade |
| --- | --- |
| PHP 8.5 | Desenvolvimento back-end |
| Laravel 13 | Framework principal da aplicação |
| Blade | Sistema de templates |
| HTML5 | Estrutura das páginas |
| CSS3 | Estilização e identidade visual |
| JavaScript | Interatividade |
| Tailwind CSS | Estilização de componentes |
| Livewire | Componentes dinâmicos |
| Flux UI | Componentes de interface |
| Laravel Fortify | Autenticação e segurança de contas |
| SQLite | Banco de dados relacional |
| Eloquent ORM | Manipulação do banco de dados |
| Vite | Compilação dos recursos front-end |
| Composer | Gerenciamento de dependências PHP |
| NPM | Gerenciamento de dependências JavaScript |
| Laravel Pint | Padronização e formatação do código |
| PHPStan e Larastan | Análise estática do código |
| Laravel Testing | Testes automatizados |
| Git | Controle de versões |
| GitHub | Hospedagem e colaboração |
| GitHub Actions | Integração contínua |

## 📋 Pré-requisitos

Antes de iniciar a instalação, certifique-se de possuir as seguintes ferramentas.

| Ferramenta | Versão de referência |
| --- | --- |
| PHP | 8.5 |
| Composer | 2.x |
| Node.js | 24.x |
| NPM | 11.x |
| Git | Versão atualizada |
| Navegador | Versão atualizada |

O PHP deve possuir as extensões exigidas pelo Laravel, incluindo:

- PDO e PDO SQLite.
- SQLite3.
- OpenSSL.
- Mbstring.
- XML e DOM.
- Ctype.
- Fileinfo.
- Tokenizer.
- Session.
- Filter.
- cURL.

**Não é necessário instalar MySQL, XAMPP ou configurar um servidor de banco de dados externo**, pois o projeto utiliza SQLite.

## 🚀 Instalação e execução

As instruções a seguir utilizam o Windows PowerShell.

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

Crie o arquivo de configuração local a partir do modelo disponibilizado:

```powershell
Copy-Item .env.example .env
```

Gere a chave de segurança da aplicação:

```powershell
php artisan key:generate
```

Verifique se o arquivo `.env` possui a seguinte configuração:

```env
DB_CONNECTION=sqlite
```

### 5. Preparar o banco de dados

Crie o arquivo do banco de dados, caso ainda não exista:

```powershell
if (!(Test-Path database/database.sqlite)) {
    New-Item -ItemType File database/database.sqlite
}
```

Execute as migrations e os seeders:

```powershell
php artisan migrate --seed
```

Esse comando criará as tabelas necessárias e importará automaticamente os personagens, jogos e reinos disponíveis na Wiki.

### 6. Configurar o armazenamento

```powershell
php artisan storage:link
```

Essa etapa permite que arquivos públicos, como fotos de perfil, sejam disponibilizados pela aplicação.

### 7. Compilar os recursos front-end

```powershell
npm.cmd run build
```

### 8. Iniciar a aplicação

```powershell
php artisan serve
```

Acesse a aplicação pelo navegador:

**http://127.0.0.1:8000**

Mantenha o terminal aberto durante a utilização do sistema.

Caso a porta 8000 esteja ocupada, utilize outra porta:

```powershell
php artisan serve --port=8001
```

Nesse caso, acesse http://127.0.0.1:8001.

### Instalação no Linux ou macOS

O processo é semelhante ao apresentado anteriormente. Utilize os seguintes comandos, na ordem indicada:

```bash
git clone https://github.com/dabliuww/mortal-kombat-wiki.git
cd mortal-kombat-wiki

composer install
npm ci

cp .env.example .env
php artisan key:generate

touch database/database.sqlite
php artisan migrate --seed
php artisan storage:link

npm run build
php artisan serve
```

A aplicação estará disponível em http://127.0.0.1:8000.

## 🔐 Acesso administrativo

Por questões de segurança, o projeto não disponibiliza contas administrativas com senhas públicas ou predefinidas.

Para testar a área administrativa em uma instalação local:

1. Inicie a aplicação.
2. Crie uma conta pelo formulário de cadastro.
3. Abra outro terminal na pasta do projeto.
4. Execute:

```powershell
php artisan tinker
```

5. Substitua o e-mail abaixo pelo e-mail da conta cadastrada:

```php
App\Models\User::where('email', 'seu-email@exemplo.com')->update(['role' => 'admin']);
```

6. Digite `exit` para sair do Tinker.
7. Entre novamente na conta.
8. Acesse o painel administrativo:

**http://127.0.0.1:8000/admin**

Esse procedimento é destinado exclusivamente ao responsável pela instalação local e não deve ser realizado em ambientes de terceiros sem autorização.

## 🗄️ Banco de dados

O projeto utiliza SQLite como sistema de gerenciamento de banco de dados, permitindo uma instalação simples e independente de servidores externos.

As migrations são responsáveis pela criação e atualização da estrutura das tabelas, enquanto os seeders realizam a importação do conteúdo inicial.

### Principais entidades

| Entidade | Responsabilidade |
| --- | --- |
| Usuários | Contas, perfis e permissões |
| Personagens | Biografias, habilidades e informações individuais |
| Jogos | Informações sobre os títulos da franquia |
| Reinos | Descrições e informações históricas |
| Favoritos | Conteúdos salvos pelos usuários |
| Comentários | Interações da comunidade |
| Contribuições | Sugestões, correções e análises administrativas |

O sistema utiliza relacionamentos entre entidades por meio do Eloquent ORM.

Dados pessoais, senhas e contas utilizadas durante o desenvolvimento não fazem parte do conteúdo inicial distribuído pelo repositório.

## 📁 Estrutura do projeto

```text
mortal-kombat-wiki/
├── .github/
│   └── workflows/
├── app/
│   ├── Actions/
│   ├── Http/
│   │   ├── Controllers/
│   │   └── Middleware/
│   ├── Models/
│   └── View/
├── bootstrap/
├── config/
├── database/
│   ├── factories/
│   ├── migrations/
│   └── seeders/
├── public/
│   └── imagens/
├── resources/
│   ├── views/
│   ├── css/
│   └── js/
├── routes/
├── storage/
├── tests/
├── .env.example
├── .gitignore
├── artisan
├── composer.json
├── composer.lock
├── package.json
├── package-lock.json
└── README.md
```

## 🧪 Testes e qualidade do código

O projeto utiliza ferramentas automatizadas para verificar a qualidade, a consistência e o funcionamento da aplicação.

Os testes utilizam um banco de dados SQLite em memória, conforme a configuração do ambiente de testes, evitando alterações nos dados locais da Wiki.

### Executar os testes automatizados

```powershell
php artisan test
```

### Verificar a formatação do código

```powershell
composer lint:check
```

### Corrigir automaticamente a formatação

```powershell
composer lint
```

### Executar a análise estática

```powershell
composer types:check
```

### Executar todas as verificações de integração contínua

```powershell
composer ci:check
```

### Verificar vulnerabilidades nas dependências

```powershell
composer audit
npm.cmd audit
```

### Resultados da validação final

| Verificação | Resultado |
| --- | --- |
| Testes automatizados | 38 aprovados |
| PHPStan — nível 7 | 0 erros |
| Laravel Pint | Aprovado |
| Auditoria do Composer | 0 vulnerabilidades detectadas |
| Auditoria do NPM | 0 vulnerabilidades detectadas |
| GitHub Actions | Aprovado |
| Instalação limpa | Validada com sucesso |

Os resultados correspondem às verificações realizadas durante a finalização do projeto e podem variar conforme futuras alterações nas dependências e no código-fonte.

## ⚙️ Integração contínua

O repositório possui um fluxo de integração contínua configurado com GitHub Actions.

A cada atualização da branch principal ou abertura de uma pull request, o ambiente automatizado realiza:

1. Download do código-fonte.
2. Configuração do PHP e Node.js.
3. Preparação do banco de dados SQLite.
4. Instalação das dependências.
5. Compilação dos recursos front-end.
6. Verificação da formatação do código.
7. Análise estática.
8. Execução dos testes automatizados.

Essa configuração permite identificar problemas antes que novas alterações sejam consideradas estáveis.

[Acompanhar execuções do GitHub Actions](https://github.com/dabliuww/mortal-kombat-wiki/actions)

## 🛡️ Segurança

O projeto utiliza mecanismos de segurança disponibilizados pelo Laravel, incluindo:

- Autenticação de usuários.
- Armazenamento de senhas por meio de hash.
- Proteção contra requisições CSRF.
- Validação de dados enviados por formulários.
- Controle de acesso por middleware.
- Separação entre usuários comuns e administradores.
- Controle de permissões para edição e exclusão de comentários.
- Proteção de arquivos de configuração por meio do `.gitignore`.
- Auditoria das dependências PHP e JavaScript.

Arquivos contendo configurações privadas, chaves de segurança, bancos de dados locais e credenciais não são distribuídos pelo repositório.

O projeto foi configurado para execução e avaliação em ambiente local de desenvolvimento.

## 💻 Validação da instalação

Para garantir a reprodução do ambiente de desenvolvimento, o projeto foi clonado novamente em uma pasta independente e instalado seguindo as instruções deste README.

Durante esse processo, foram verificadas:

- Instalação das dependências PHP.
- Instalação das dependências JavaScript.
- Configuração do ambiente.
- Geração da chave da aplicação.
- Criação do banco de dados SQLite.
- Execução das migrations.
- Importação do conteúdo inicial.
- Configuração do armazenamento.
- Compilação dos recursos front-end.
- Inicialização e funcionamento da aplicação.

A instalação limpa foi concluída com sucesso no Windows, demonstrando que o projeto pode ser executado a partir dos arquivos disponibilizados no GitHub, sem depender do ambiente original de desenvolvimento.

## 🎓 Finalidade educacional

Este projeto foi desenvolvido como atividade final escolar, colocando em prática conhecimentos relacionados a:

- Desenvolvimento web full-stack.
- Programação orientada a objetos.
- Arquitetura MVC.
- Modelagem de bancos de dados.
- Desenvolvimento de interfaces.
- Autenticação e autorização.
- Operações CRUD.
- Validação de dados.
- Trabalho colaborativo.
- Versionamento de código.
- Testes automatizados.
- Integração contínua.
- Documentação técnica.

A proposta foi desenvolver uma aplicação web funcional, integrando diferentes conhecimentos adquiridos durante a formação escolar.

## 📌 Considerações finais

A Mortal Kombat Wiki reúne funcionalidades de consulta, interação entre usuários e gerenciamento administrativo em uma única aplicação.

O projeto representa a aplicação prática dos conhecimentos adquiridos durante o curso, desde a estruturação do banco de dados até a implementação, documentação e validação do sistema.

Algumas imagens externas dependem de conexão com a internet para serem exibidas.

---

**Mortal Kombat Wiki — Projeto Final Escolar**

Desenvolvido por Pedro Felipe e Luiz Miguel.

Projeto educacional • Não oficial • Sem finalidade comercial.
