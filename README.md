# 🔐 SafeShare

A simple, secure, and elegant **one-time secret sharing application** built with Laravel.
Share sensitive information safely — once viewed, it’s gone forever.

---

## 🚀 Features

* 🔗 Generate secure shareable links
* 👁️ One-time secret view (auto-delete after access)
* ⏳ Expiry-based secret destruction
* 🔐 Optional password protection
* 📋 Copy-to-clipboard sharing
* ⚡ Clean and minimal UI

---

## 🛠️ Tech Stack

* **Backend:** Laravel
* **Frontend:** Blade / Tailwind (or your UI)
* **Database:** MySQL
* **Security:** Encrypted storage + auto-deletion logic

---

## 📦 Installation

```bash
git clone git@github.com:Ishtiyakpasa/SafeShare.git
cd SafeShare

composer install
cp .env.example .env

php artisan key:generate
php artisan migrate

php artisan serve
```

---

## ⚙️ Configuration

Update your `.env` file:

```env
APP_NAME=SafeShare
APP_URL=http://127.0.0.1:8000

DB_DATABASE=your_db
DB_USERNAME=your_user
DB_PASSWORD=your_password
```

---

## 📸 Screenshots

### 🏠 Create Secret

![Home](https://raw.githubusercontent.com/Ishtiyakpasa/SafeShare/main/public/images/home.png)

### 🔗 Generated Link Page

![Link Page](https://raw.githubusercontent.com/Ishtiyakpasa/SafeShare/main/public/images/link-page.png)

### 🔐 Password Protected Access

![Password Page](https://raw.githubusercontent.com/Ishtiyakpasa/SafeShare/main/public/images/password-page.png)

### 🔓 Secret View

![Result Page](https://raw.githubusercontent.com/Ishtiyakpasa/SafeShare/main/public/images/result-page.png)

---

## 🔐 How It Works

1. User creates a secret
2. A unique secure link is generated
3. Optional password can be added
4. Recipient opens the link
5. Secret is **deleted immediately after viewing**

---

## 📁 Project Structure (Important Parts)

```
app/
routes/
resources/views/
public/images/
```

---

## 🧪 Future Enhancements

* 🔔 Email notification on secret access
* 📊 Access logs / analytics
* 📱 Mobile-friendly UI improvements
* 🌐 API support for integrations

---

## 🤝 Contributing

Contributions are welcome!

1. Fork the repo
2. Create your feature branch
3. Commit your changes
4. Push and create a PR

---

## 📄 License

This project is open-sourced under the **MIT License**.

---

## ⭐ Support

If you like this project, give it a ⭐ on GitHub!

---
