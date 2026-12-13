# Nas Digital

The official website for **Nas Digital** by Mr. Nas (Nasir Uddin) — a UK-based digital growth agency and personal brand hub. The site combines a link-in-bio landing page, an AI-powered assistant chatbot, real-time visitor analytics, and a full admin panel.

> Live: [https://nasdigital.uk](https://nasdigital.uk)

## Features

### Public site
- **Link-in-bio landing page** — hero card, quick pills, curated link cards, social links, and a "Buy me a coffee" supporter widget.
- **Digital Growth landing page** — a second "features" view with a hero ticker, animated background, and feature cards (swap-style navigation between views).
- **AI Chatbot — "Mr. Nas AI Assistant"** — a floating chat widget powered by the **Groq** LLM API.
  - Answers only from a curated knowledge base (about Mr. Nas, services, pricing, contact, projects, etc.).
  - Fallback hand-off message when it cannot confidently answer.
  - Conversation history persisted per visitor, with session-based resume.
  - Suggested questions, rate limiting, and markdown-style rendering of replies.
- **"Talk with Mr. Nas"** — visitors can hand off the chat to a human by leaving their name and Telegram username.
- **Visitor tracking** — profiles each visitor (IP, country, city, browser, device, OS, language, screen resolution, referrer) and shows a visit counter.
- **SEO** — generated `robots.txt` and `sitemap.xml`.

### Admin panel (`/admin`)
- Authenticated admin area (session + `is_admin` guard).
- **Dashboard** — key metrics overview.
- **Knowledge base** — manage AI chatbot knowledge entries with categories, keywords, icons, and sort order.
- **Site content** — edit hero, pills, social links, coffee widget, and link cards (create/edit/reorder/delete).
- **Site settings** — branding, SEO meta, and features landing content.
- **Feature cards** — manage the feature cards shown on the Digital Growth page.
- **Visitors** — browse visitor profiles and their sessions.
- **Conversations** — review chat history with every visitor.
- **Human requests** — manage and resolve human hand-off requests.

### Notifications (Telegram bot)
Every meaningful event is pushed to a Telegram channel in real time:
- New website visitor (full device/geo profile)
- New chat started
- Visitor chat messages
- Human support requests (with name + Telegram username)
- Low-confidence AI answers (so the team can follow up)

## Tech stack

- **Backend:** Laravel 12 (PHP ^8.2), MySQL
- **Frontend:** React 19, Vite 7, Tailwind CSS 4
- **AI:** Groq API (`/openai/v1/chat/completions`) — model configurable via `.env`
- **Notifications:** Telegram Bot API
- **Infrastructure:** Shared hosting / cPanel-friendly deployment (`deploy.sh`)

## Project structure

```
app/
├── Services/
│   ├── ChatService.php          # Chat orchestration, rate limiting, history
│   ├── GroqService.php          # Groq LLM calls + knowledge-base prompt
│   ├── TelegramService.php      # All Telegram notifications
│   └── VisitorProfileService.php# Visitor geo/device profiling
├── Http/Controllers/
│   ├── Admin/                   # Admin panel controllers
│   └── Api/                     # Public JSON API controllers
└── Models/                      # Visitor, Conversation, Message, KnowledgeEntry, ...
resources/js/                    # React components (Landing, Features, Chatbot, ...)
routes/web.php                   # Public + admin routes
routes/api.php                   # Public JSON API
database/seeders/                # Site content, knowledge base, admin user
deploy.sh                        # Shared-hosting deployment script
```

## Getting started

### Requirements
- PHP ^8.2
- Composer
- Node.js + npm
- MySQL (or another supported Laravel database)

### Installation

```bash
# 1. Install PHP + JS dependencies
composer install
npm install

# 2. Environment setup
cp .env.example .env
php artisan key:generate

# 3. Configure .env — database, plus:
GROQ_API_KEY=your_groq_api_key
GROQ_MODEL=openai/gpt-oss-120b
TELEGRAM_BOT_TOKEN=your_bot_token
TELEGRAM_CHAT_ID=your_chat_id

# 4. Database
php artisan migrate --seed
php artisan storage:link

# 5. Frontend (dev mode)
npm run dev

# 6. Serve
php artisan serve
```

Or run the all-in-one setup and dev scripts:

```bash
composer run setup   # install deps, migrate, build assets
composer run dev     # serve + queue + logs + vite concurrently
```

### Admin user

`php artisan db:seed --class=AdminUserSeeder` creates an admin account:

```
Email: admin@nasdigital.uk
Password: printed to the console (random)
```

> Change it after first login via the seeded user or the database.

### API

Public JSON API (used by the React frontend):

| Endpoint | Method | Description |
| --- | --- | --- |
| `/api/site-content` | GET | Hero, pills, socials, links, settings |
| `/api/features` | GET | Features landing content |
| `/api/feature-cards` | GET | Feature cards |
| `/api/chat` | POST | Send a chat message to the AI |
| `/api/history` | POST | Fetch the current session's history |
| `/api/human` | POST | Request human support |
| `/api/visits` | GET/POST | Visit tracking + counter |

## Production deployment

A deployment script for shared hosting / cPanel is included:

```bash
# On the server, inside the project directory
bash deploy.sh
```

The script:
1. Copies `.env.production` → `.env` (if `.env` is missing)
2. Installs PHP dependencies (production mode)
3. Generates an `APP_KEY` if missing
4. Runs migrations
5. Sets storage permissions and symlinks `public_html/storage`
6. Builds Laravel config/route/view caches
7. Wires `public_html/index.php` to the app
8. Ensures an HTTPS redirect in `public_html/.htaccess`

> Frontend assets must be built (`npm run build`) and the `public/build` output uploaded to the server.

## Testing

```bash
composer run test   # clears config then runs the test suite
```

## License

This project is open-sourced under the [MIT license](https://opensource.org/licenses/MIT).