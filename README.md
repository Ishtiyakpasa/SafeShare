# 🔐 SafeShare

SafeShare is a simple and secure one-time secret sharing application built with Laravel.

## ✨ Features

- 🔗 Share secrets via secure link
- 👁️ One-time view (auto delete after access)
- ⏳ Expiry-based secrets
- 🔐 Optional password protection
- 📋 Copy-to-clipboard link sharing

## 🚀 Installation

```bash
git clone git@github.com:Ishtiyakpasa/SafeShare.git
cd safeshare
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve

📸 Screenshots

### 🏠 Create Secret
![Home](https://raw.githubusercontent.com/Ishtiyakpasa/SafeShare/main/public/images/home.png)

### 🔗 Generated Link Page
![Link Page](https://raw.githubusercontent.com/Ishtiyakpasa/SafeShare/main/public/images/link-page.png)

### 🔐 Password Protected Access
![Password Page](https://raw.githubusercontent.com/Ishtiyakpasa/SafeShare/main/public/images/password-page.png)

### 🔓 Secret View
![Result Page](https://raw.githubusercontent.com/Ishtiyakpasa/SafeShare/main/public/images/result-page.png)

📄 License
This project is open-sourced under the MIT License.