# Stoneacre Live Chat

A real-time customer live chat application built with Laravel for the Stoneacre car dealership. Customers chat via a widget on the dealership website; agents manage conversations through a backend dashboard.

---

## Tech Stack

- **Backend:** Laravel 13, PHP 8.5
- **Database:** SQLite
- **Frontend:** Vanilla JS, no framework
- **Real-time:** Client-side polling (3-second interval)

---

## Features

### Customer Widget
- Floating widget (desktop) / fullscreen (mobile)
- Desk selection: Sales, Service, Bodyshop
- Working hours check (9am–5pm Europe/London)
- Out-of-hours: leave a message form
- Secure per-chat customer token
- Polls every 3 seconds for agent replies

### Agent Dashboard
- Queue of waiting chats (filtered to assigned desks)
- One-click chat acceptance
- Real-time message thread with reply composer
- Close chat button

### Supervisor
- Sees all desks, all waiting and active chats
- Manage desk assignments — add or remove agents per desk

---

## Setup

```bash
git clone <repo>
cd stoneacre-live-chat

composer install
cp .env.example .env
php artisan key:generate

touch database/database.sqlite
php artisan migrate
php artisan db:seed

php artisan serve
```

Visit `http://127.0.0.1:8000`

---

## Login Credentials

| Role       | Email                         | Password |
|------------|-------------------------------|----------|
| Supervisor | supervisor@stoneacre.test     | password |
| Sales      | sales.agent@stoneacre.test    | password |
| Service    | service.agent@stoneacre.test  | password |
| Bodyshop   | bodyshop.agent@stoneacre.test | password |

---

## Key URLs

| URL                     | Description                |
|-------------------------|----------------------------|
| `/chat`                 | Customer chat widget       |
| `/login`                | Agent / supervisor login   |
| `/dashboard`            | Agent queue dashboard      |
| `/agent/chats/{id}`     | Individual chat view       |
| `/supervisor/desks`     | Desk assignment management |

---

## Project Structure

```
app/Http/Controllers/
├── Auth/LoginController.php       # Agent authentication
├── CustomerChatController.php     # Customer-facing chat API
├── AgentChatController.php        # Agent chat actions
├── DashboardController.php        # Queue dashboard
└── SupervisorController.php       # Desk management

app/Models/
├── User.php      # Agent / supervisor
├── Desk.php      # Sales, Service, Bodyshop
├── Chat.php      # Chat session
└── Message.php   # Individual messages

resources/views/
├── chat/widget.blade.php          # Customer widget
├── dashboard.blade.php            # Agent queue
├── agent/chat.blade.php           # Agent chat view
├── supervisor/desks.blade.php     # Desk assignments
└── layouts/agent.blade.php        # Shared admin layout
```

---

## Database Schema

| Table       | Purpose                                       |
|-------------|-----------------------------------------------|
| `users`     | Agents and supervisors (`role` column)        |
| `desks`     | Departments (Sales, Service, Bodyshop)        |
| `desk_user` | Pivot — which agents belong to which desk     |
| `chats`     | Chat sessions with status and customer token  |
| `messages`  | Individual messages with `sender_type`        |

**Chat statuses:** `waiting` → `active` → `closed` (or `out_of_hours`)
