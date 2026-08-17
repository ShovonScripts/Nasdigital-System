# Nas Digital — Website & AI Chatbot

Official website for **Nas Digital** (`nasdigital.uk`) — a UK-based digital growth agency founded by **Nasir Uddin (Mr. Nas)**.

Stack: **Laravel 12** (API + Blade admin) · **React + Vite** (SPA frontend) · **MySQL/MariaDB** · **Groq AI** chatbot · **Telegram** notifications.

## Features

- **Public site (React SPA)** — landing page with hero card, link cards to the Nas Digital ecosystem, social links, Buy Me a Coffee, visitor counter, custom cursor & particle background.
- **AI Chatbot** — "Mr. Nas AI Assistant" widget built on Groq (llama-3.3-70b-versatile) with a knowledge base stored in the DB.
- **Admin panel** (`/admin`) — login, dashboard stats, knowledge-base CRUD, visitors & conversations (with message threads), and human-support request management.
- **Telegram notifications** — new visits, new chats, visitor messages, low-confidence AI answers, and human-support requests.
- **SEO** — Blade-rendered meta/JSON-LD, `robots.txt`, `sitemap.xml`.

## Local setup

```bash
# Requirements: PHP 8.2+, Composer, Node 20+, MySQL/MariaDB
composer install
cp .env.example .env          # set DB credentials + GROQ_API_KEY + TELEGRAM_BOT_TOKEN
php artisan key:generate
npm install
php artisan migrate --seed
npm run build
php artisan serve
```

- Site: `http://127.0.0.1:8000`
- Admin: `http://127.0.0.1:8000/admin`

## API endpoints

| Method | Endpoint        | Purpose                              |
|--------|-----------------|--------------------------------------|
| POST   | `/api/chat`     | Send a chat message, get AI reply    |
| POST   | `/api/history`  | Fetch conversation history           |
| POST   | `/api/human`    | Request human support                |
| GET/POST | `/api/visits` | Visitor tracking (Telegram notify)   |

## Project layout

```
app/Services/            GroqService, TelegramService, VisitorProfileService, ChatService
app/Http/Controllers/Api/   Public JSON API controllers
app/Http/Controllers/Admin/ Blade admin controllers
resources/js/            React SPA (components/, lib/)
resources/views/app.blade.php   SEO shell that mounts the React app
resources/views/admin/   Admin panel Blade views
database/seeders/        Admin user + knowledge base
```

## Notes

- Secrets live in `.env` only (never commit it). `AdminUserSeeder` prints a random password on `migrate --seed`.
- Rebuild the frontend after changing `resources/js` with `npm run build` (or `npm run dev` for hot reload).
- Admin default login is seeded as `admin@nasdigital.uk` with a random password printed during seeding.