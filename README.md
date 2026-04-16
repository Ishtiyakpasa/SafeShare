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