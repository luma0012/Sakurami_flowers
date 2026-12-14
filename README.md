# 🌸 Sakurami Flowers

<div align="center">

### Um livro botânico digital para descobrir, registrar e cultivar o encanto das flores.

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
- **Jardim da Comunidade:** espaço público para explorar as flores cadastradas.
- **Detalhes das flores:** páginas individuais com informações sobre cada espécie.
- **Meu Jardim:** espaço pessoal para cadastrar e organizar flores.
- **Cadastro de flores:** formulário para adicionar novas espécies e suas informações.
- **Perfil do usuário:** área para visualizar e personalizar informações da conta.
- **Autenticação:** sistema de cadastro e login.
- **Painel administrativo:** área destinada ao gerenciamento da aplicação.

## 🪻 Tecnologias utilizadas

- PHP 8.4
- Laravel 12
- MySQL
- Blade
- HTML5
- CSS3
- JavaScript
- Vite

## 🌿 Estrutura do projeto

O projeto utiliza a arquitetura MVC (Model-View-Controller):

- **Models:** responsáveis pela representação e interação com os dados.
- **Views:** responsáveis pela interface apresentada ao usuário.
- **Controllers:** responsáveis pelas regras de negócio e pelo processamento das requisições.

Também utiliza rotas, migrations, middlewares e arquivos de configuração próprios do Laravel.

---

## 💻 Instalação e execução

### Pré-requisitos

Antes de começar, é necessário ter instalado:

- PHP 8.4 ou superior.
- Composer.
- Node.js e NPM.
- MySQL.
- Git.

No Windows, o XAMPP pode ser utilizado para disponibilizar o MySQL.

### 🪟 Windows — PowerShell

**1. Clone o repositório:**

```powershell
git clone https://github.com/luma0012/Sakurami_flowers.git
```

**2. Acesse a pasta:**

```powershell
cd Sakurami_flowers
```

**3. Instale as dependências:**

```powershell
composer install
npm install
```

**4. Configure o ambiente:**

```powershell
Copy-Item .env.example .env
```

**5. Gere a chave da aplicação:**

```powershell
php artisan key:generate
```

**6. Configure o banco de dados:**

Crie um banco de dados MySQL e configure o arquivo `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sakurami_flowers
DB_USERNAME=root
DB_PASSWORD=
```

Ajuste as credenciais conforme sua instalação do MySQL.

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

Acesse: http://127.0.0.1:8000

Para executar o Vite em modo de desenvolvimento, utilize outro terminal:

```powershell
npm.cmd run dev
```

### 🐧 Linux — Terminal

**1. Clone o repositório:**

```bash
git clone https://github.com/luma0012/Sakurami_flowers.git
```

**2. Acesse a pasta:**

```bash
cd Sakurami_flowers
```

**3. Instale as dependências:**

```bash
composer install
npm install
```

**4. Configure o ambiente:**

```bash
cp .env.example .env
```

**5. Gere a chave da aplicação:**

```bash
php artisan key:generate
```

**6. Configure o banco de dados:**

Crie um banco de dados MySQL e configure o arquivo `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sakurami_flowers
DB_USERNAME=seu_usuario
DB_PASSWORD=sua_senha
```

Substitua os dados pelas credenciais do seu MySQL.

**7. Execute as migrations:**

```bash
php artisan migrate
```

**8. Crie o link de armazenamento:**

```bash
php artisan storage:link
```

**9. Ajuste as permissões:**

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

Acesse: http://127.0.0.1:8000

Para executar o Vite em modo de desenvolvimento:

```bash
npm run dev
```

---

## 🌺 Desenvolvedoras

**Luma Melo da Silva — Nº 31**

**Juliana Silveira Silva(Colaboradora) — Nº 26**

Projeto acadêmico desenvolvido com Laravel.

## 🌸 Considerações finais

O Sakurami Flowers foi desenvolvido com o propósito de aplicar conhecimentos de desenvolvimento web, banco de dados e organização de aplicações utilizando Laravel.

O projeto também representa uma oportunidade de explorar a relação entre tecnologia, criatividade e natureza, transformando a ideia de um livro botânico em uma experiência digital.

---

<div align="center">

**Sakurami Flowers** 🌸

*Tecnologia, natureza e criatividade em um só lugar.*

</div>