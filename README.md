# 🌸 Sakurami Flowers

O **Sakurami Flowers** é uma aplicação web desenvolvida para criar um espaço digital dedicado ao universo das flores. A plataforma permite cadastrar, consultar e compartilhar informações sobre diferentes espécies, reunindo conhecimentos botânicos em um ambiente delicado e organizado.

## Sobre o projeto

O projeto foi desenvolvido com o objetivo de proporcionar uma experiência de exploração e organização de informações sobre flores, valorizando suas características, significados e cuidados.

A aplicação possui uma proposta visual inspirada em um jardim botânico digital.

## Funcionalidades

- Cadastro e autenticação de usuários.
- Cadastro de flores.
- Consulta às flores cadastradas.
- Jardim da comunidade.
- Jardim pessoal do usuário.
- Visualização de informações detalhadas sobre cada flor.
- Perfil de usuário.
- Área administrativa com acesso restrito.

## Tecnologias utilizadas

- PHP 8.4
- Laravel 12
- MySQL
- HTML5
- CSS3
- JavaScript
- Blade
- Vite
- Git e GitHub

## Estrutura do projeto

O Sakurami Flowers utiliza a arquitetura MVC (Model-View-Controller), disponibilizada pelo Laravel.

- **Models:** responsáveis pela representação e manipulação dos dados.
- **Views:** responsáveis pela interface apresentada ao usuário.
- **Controllers:** responsáveis pelo processamento das requisições e regras da aplicação.
- **Migrations:** responsáveis pela estruturação do banco de dados.

## Instalação e execução

### Requisitos

Antes de iniciar, é necessário ter instalado:

- PHP 8.4 ou superior.
- Composer.
- Node.js e npm.
- MySQL.
- Git.

### Windows

1. Clone o repositório:

```bash
git clone https://github.com/luma0012/Sakurami_flowers.git
```

2. Entre na pasta:

```bash
cd Sakurami_flowers
```

3. Instale as dependências:

```bash
composer install
npm install
```

4. Crie o arquivo de ambiente:

```powershell
Copy-Item .env.example .env
```

5. Gere a chave da aplicação:

```bash
php artisan key:generate
```

6. Configure o banco de dados no arquivo `.env`, utilizando o nome do banco criado no MySQL.

7. Execute as migrations:

```bash
php artisan migrate
```

8. Crie o link de armazenamento:

```bash
php artisan storage:link
```

9. Compile os arquivos:

```bash
npm.cmd run build
```

10. Inicie o servidor:

```bash
php artisan serve
```

### Linux

1. Clone o repositório:

```bash
git clone https://github.com/luma0012/Sakurami_flowers.git
```

2. Entre na pasta:

```bash
cd Sakurami_flowers
```

3. Instale as dependências:

```bash
composer install
npm install
```

4. Crie o arquivo de ambiente:

```bash
cp .env.example .env
```

5. Gere a chave da aplicação:

```bash
php artisan key:generate
```

6. Configure o banco de dados no arquivo `.env`.

7. Execute as migrations:

```bash
php artisan migrate
```

8. Crie o link de armazenamento:

```bash
php artisan storage:link
```

9. Compile os arquivos:

```bash
npm run build
```

10. Inicie o servidor:

```bash
php artisan serve
```

Após iniciar o servidor, acesse o endereço indicado no terminal, geralmente `http://127.0.0.1:8000`.

## Desenvolvedoras

**Luma Melo da Silva — Nº 31**

**Juliana Silveira Silva(contribuidora) — Nº 26**

## Considerações finais

O Sakurami Flowers é um projeto desenvolvido com Laravel, que reúne desenvolvimento web, organização de dados e uma proposta visual inspirada na natureza.

O projeto representa a aplicação prática dos conhecimentos adquiridos durante o processo de desenvolvimento.