 <div align="center">

# 🌸 Sakurami Flowers

### Um livro botânico digital para descobrir, registrar e cultivar o encanto das flores.

<p><em>“Cada flor guarda uma história, e cada história merece ser preservada.”</em></p>

![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-8.4-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-Database-4479A1?style=for-the-badge&logo=mysql&logoColor=white)

![Status](https://img.shields.io/badge/Status-Em%20desenvolvimento-dc8b9b?style=flat-square)
![Projeto](https://img.shields.io/badge/Projeto-Acadêmico-60464b?style=flat-square)

</div>

---

## ✿ Sobre o projeto

O **Sakurami Flowers** é uma aplicação web desenvolvida com Laravel, idealizada como um livro botânico digital.

A proposta é proporcionar um espaço onde os usuários possam explorar diferentes espécies de flores, conhecer suas características e construir sua própria coleção botânica.

Mais do que um catálogo, o Sakurami busca oferecer uma experiência delicada e organizada, unindo tecnologia, natureza e criatividade em um ambiente de identidade visual floral.

## 🌷 Funcionalidades

- **Página inicial:** apresentação do projeto e de sua proposta.
- **Jardim:** espaço público para explorar as flores cadastradas.
- **Detalhes das flores:** página individual com informações sobre cada espécie.
- **Meu jardim:** espaço pessoal para cadastrar e organizar flores.
- **Cadastro de flores:** formulário para adicionar novas espécies e suas informações.
- **Perfil do usuário:** área para visualizar e personalizar informações da conta.
- **Autenticação:** sistema de cadastro e login.
- **Painel administrativo:** área destinada ao gerenciamento da aplicação.

## 🪻 Tecnologias utilizadas

| Tecnologia | Utilização |
|---|---|
| PHP 8.4 | Linguagem de programação |
| Laravel 12 | Framework principal |
| MySQL | Banco de dados |
| Blade | Sistema de templates |
| HTML5 | Estrutura das páginas |
| CSS3 | Estilização e identidade visual |
| JavaScript | Interatividade |
| Vite | Gerenciamento dos recursos front-end |

## 🌿 Estrutura do projeto

O projeto segue a arquitetura MVC (Model-View-Controller), organizada em três partes principais:

- **Models:** responsáveis pela representação e interação com os dados.
- **Views:** responsáveis pela interface apresentada ao usuário.
- **Controllers:** responsáveis pelas regras de negócio e pelo processamento das requisições.

Também utiliza rotas, migrations, middlewares e arquivos de configuração próprios do Laravel.

---

## 💻 Instalação e execução

Para executar o Sakurami Flowers localmente, siga as instruções correspondentes ao seu sistema operacional.

### Pré-requisitos

Antes de começar, é necessário ter:

- PHP 8.4 ou superior, com as extensões necessárias para Laravel.
- Composer.
- Node.js e NPM.
- MySQL.
- Git.

No Windows, o XAMPP pode ser utilizado para disponibilizar o Apache e o MySQL.

### 🪟 Windows — PowerShell

**1. Clone o repositório:**

```powershell
git clone https://github.com/luma0012/Sakurami_flowers.git
```

**2. Acesse a pasta do projeto:**

```powershell
cd Sakurami_flowers
```

**3. Instale as dependências:**

```powershell
composer install
npm install
```

**4. Configure o arquivo de ambiente:**

```powershell
Copy-Item .env.example .env
```

**5. Gere a chave da aplicação:**

```powershell
php artisan key:generate
```

**6. Configure o banco de dados:**

Crie um banco de dados MySQL e atualize as informações no arquivo `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sakurami_flowers
DB_USERNAME=root
DB_PASSWORD=
```

Os valores de usuário e senha devem corresponder à configuração do MySQL instalado.

**7. Execute as migrations:**

```powershell
php artisan migrate
```

**8. Crie o link de armazenamento:**

```powershell
php artisan storage:link
```

**9. Compile os arquivos front-end:**

```powershell
npm.cmd run build
```

**10. Inicie o servidor:**

```powershell
php artisan serve
```

Acesse no navegador:

`http://127.0.0.1:8000`

Para trabalhar com o Vite em modo de desenvolvimento, abra outro terminal na pasta do projeto e execute:

```powershell
npm.cmd run dev
```

### 🐧 Linux — Terminal

**1. Clone o repositório:**

```bash
git clone https://github.com/luma0012/Sakurami_flowers.git
```

**2. Acesse a pasta do projeto:**

```bash
cd Sakurami_flowers
```

**3. Instale as dependências:**

```bash
composer install
npm install
```

**4. Configure o arquivo de ambiente:**

```bash
cp .env.example .env
```

**5. Gere a chave da aplicação:**

```bash
php artisan key:generate
```

**6. Configure o banco de dados:**

Crie um banco de dados MySQL e atualize as informações no arquivo `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sakurami_flowers
DB_USERNAME=seu_usuario
DB_PASSWORD=sua_senha
```

Substitua os dados de exemplo pelas credenciais do seu MySQL.

**7. Execute as migrations:**

```bash
php artisan migrate
```

**8. Crie o link de armazenamento:**

```bash
php artisan storage:link
```

**9. Ajuste as permissões das pastas necessárias:**

```bash
chmod -R 775 storage bootstrap/cache
```

**10. Compile os arquivos front-end:**

```bash
npm run build
```

**11. Inicie o servidor:**

```bash
php artisan serve
```

Acesse no navegador:

`http://127.0.0.1:8000`

Para trabalhar com o Vite em modo de desenvolvimento, abra outro terminal e execute:

```bash
npm run dev
```

---

## 🌺 Identificação da desenvolvedora

| Informação | Identificação |
|---|---|
| Desenvolvedora | **Luma Silva** |
| Número | **31** |
| Projeto | Sakurami Flowers |
| Repositório | [Sakurami Flowers — GitHub](https://github.com/luma0012/Sakurami_flowers) |

## 🌸 Considerações finais

O Sakurami Flowers é um projeto desenvolvido com o propósito de aplicar conhecimentos de desenvolvimento web, banco de dados e organização de aplicações utilizando Laravel.

A construção do sistema também representa uma oportunidade de explorar a relação entre tecnologia, criatividade e natureza, transformando a ideia de um livro botânico em uma experiência digital.

<div align="center">

**Feito com dedicação e carinho por Luma Silva.** 🌷

*Sakurami Flowers — onde cada flor tem seu espaço.*

</div>