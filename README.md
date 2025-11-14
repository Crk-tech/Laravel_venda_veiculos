# Projeto AutoStore - Sistema de Venda de Veículos (Laravel)

Sistema para gerenciamento de veículos, marcas, modelos, cores, com área administrativa e área pública

------------------------------------------------------------------------

## 📌 Tecnologias utilizadas

-   **PHP 8.4**
-   **Laravel**
-   **MySQL**
-   **Bootstrap**
-   **Laravel Breeze (Autenticação)**

------------------------------------------------------------------------

## 📥 Clonar e instalar o projeto

Siga os passos abaixo para rodar o projeto na sua máquina.

### **1. Clonar o repositório**

``` bash
git clone https://github.com/Crk-tech/Laravel_venda_veiculos.git
```

Entrar no diretório:

``` bash
cd Laravel_venda_veiculos
```

------------------------------------------------------------------------

### **2. Instalar dependências do PHP (Composer)**

``` bash
composer install
```

💡 *O diretório `vendor/` não é enviado para o GitHub, então é
obrigatório rodar esse comando.*

------------------------------------------------------------------------

### **3. Criar o arquivo `.env`**

O Laravel não envia o `.env` para o GitHub (por segurança).

Crie uma cópia do exemplo:

``` bash
cp .env.example .env
```

Ou no Windows:

``` bash
copy .env.example .env
```

------------------------------------------------------------------------

### **4. Configurar o banco de dados**

Edite o arquivo `.env` e configure:

    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=vd_veiculos
    DB_USERNAME=root
    DB_PASSWORD=

------------------------------------------------------------------------

### **5. Gerar a chave da aplicação**

``` bash
php artisan key:generate
```

------------------------------------------------------------------------

### **6. Rodar as migrations**

``` bash
php artisan migrate
```

------------------------------------------------------------------------

### **7. Criar um usuário admin**

``` bash
php artisan db:seed
```

------------------------------------------------------------------------

### **8. Iniciar o servidor local**

``` bash
php artisan serve
```

O sistema ficará disponível em:

    http://127.0.0.1:8000

------------------------------------------------------------------------

## 🔐 Login e acesso

### 👤 Área Pública

-   Página inicial com listagem de veículos
-   Detalhes de veículo
-   Cadastro de usuário
-   Login
-   Menu personalizado para usuário logado

### 🛠 Área Administrativa

Disponível somente para usuários com `is_admin = 1`.

Acessar com usuário: admin@sitecarhub.com
  
Senha:admin@123

    /admin

------------------------------------------------------------------------

## Imagens do projeto

### Área pública

<img width="1920" height="937" alt="img1" src="https://github.com/user-attachments/assets/d8e91b0a-b38e-44d4-b88c-6ce61254f076" />

------------------------------------------------------------------------

<img width="1917" height="940" alt="img2" src="https://github.com/user-attachments/assets/eb9adca7-2892-49c2-9e45-6d47d95c54af" />

------------------------------------------------------------------------

<img width="1920" height="938" alt="img3" src="https://github.com/user-attachments/assets/c72f035f-e977-4187-b09d-e56a7d1d5584" />

------------------------------------------------------------------------

<img width="1920" height="937" alt="img4" src="https://github.com/user-attachments/assets/34c8b2ed-69a3-459f-b92b-87e58a0aff36" />

------------------------------------------------------------------------

<img width="1920" height="937" alt="img5" src="https://github.com/user-attachments/assets/41937c25-c1ce-4e04-a91e-89e8ddc10767" />

------------------------------------------------------------------------

### Área administrativa

<img width="1920" height="935" alt="img6" src="https://github.com/user-attachments/assets/38236bd4-321e-4fb7-aa0c-5f089e7a2bf6" />

------------------------------------------------------------------------

<img width="1920" height="937" alt="img7" src="https://github.com/user-attachments/assets/0ca94019-bcda-4be1-a174-5967a0bb0a91" />

------------------------------------------------------------------------

<img width="1920" height="937" alt="img8" src="https://github.com/user-attachments/assets/d7a5aea2-42e2-452a-968f-cb1820cc888f" />

------------------------------------------------------------------------

<img width="1920" height="935" alt="img9" src="https://github.com/user-attachments/assets/6af657a1-55f5-4483-8116-72b0f0940c98" />

------------------------------------------------------------------------

<img width="1920" height="941" alt="img10" src="https://github.com/user-attachments/assets/06b89bcc-6d02-4f8a-9f67-4b3c0e6d48a2" />

------------------------------------------------------------------------

<img width="1920" height="936" alt="img11" src="https://github.com/user-attachments/assets/54f87b29-e7ad-4465-b36a-8a26092f2eb8" />

------------------------------------------------------------------------

<img width="1920" height="937" alt="img12" src="https://github.com/user-attachments/assets/9f19a96b-3568-4350-aa16-d6fd54b81ac8" />

------------------------------------------------------------------------

<img width="1920" height="937" alt="img13" src="https://github.com/user-attachments/assets/863fcf48-f30a-4cfd-a789-9dd9cb5aacfe" />
