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

🏠 Create Secret
<img src="path-or-url" alt="public/images/home.png" width="200" height="100">

🔗 Generated Link Page
<img src="path-or-url" alt="public/images/link-page.png" width="200" height="100">

🔐 Password Protected Access
<img src="path-or-url" alt="public/images/password-page.png" width="200" height="100">

🔓 Secret View
<img src="path-or-url" alt="public/images/result-page.png" width="200" height="100">

📄 License
This project is open-sourced under the MIT License.