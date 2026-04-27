# E-Learning Platform — PHP MVC (XAMPP)

A modern, framework-free e-learning platform built with strict MVC, PDO, a
unified blue design system, charts, dynamic chapter authoring and an in-video
AI assistant powered by Gemini.

## ✨ What's inside

- **Strict MVC** — controllers / models / views, no framework, no autoloader magic.
- **Blue design system** — single shared `public/assets/theme.css` (gradients,
  rounded corners, soft shadows, animations).
- **Top navbar everywhere** — front office *and* back office (back office keeps its sidebar too).
- **Animated formation cards** — hover lift, image zoom, stars from likes.
- **Detail modal** on every card → click to inspect → "Enroll & Watch" CTA.
- **Video page**: HTML5 player, clickable chapters, autosave progress, resume
  from last position, **AI chat panel** (Gemini), engagement insights.
- **Admin dashboard**: 4 stat cards, **donut / bar / line / bucket charts**
  (Chart.js via CDN), most-liked / most-viewed highlights, performance table
  with average-progress bars.
- **Dynamic chapter UI** — no more raw JSON: add/remove rows with title,
  start, end. Backend builds the JSON itself.

## 📁 Folder structure

```
elearning/
├── app/
│   ├── controllers/   AuthController.php, HomeController.php, VideoController.php,
│   │                  AdminController.php, AiController.php
│   ├── models/        Database.php (PDO singleton), User.php, Formation.php,
│   │                  Participation.php
│   └── views/
│       ├── auth/login.php
│       ├── front/     home.php, listing.php, video.php, _card.php,
│       │              _detail_modal.php, _helpers.php
│       ├── admin/     dashboard.php, formations.php
│       └── layouts/   front_header / front_footer / admin_header / admin_footer
├── config/config.php
├── public/
│   ├── assets/theme.css     (the design system)
│   ├── assets/front/css/…   (kept for reference)
│   ├── assets/admin/css/…   (kept for reference)
│   ├── uploads/             (uploaded MP4s)
│   ├── index.php            (front-controller / router)
│   ├── login.index.php      (entry point)
│   └── .htaccess
└── sql/elearning.sql
```

## 🚀 Setup with XAMPP

1. Copy the `elearning/` folder into `C:\xampp\htdocs\`.
2. Start **Apache** and **MySQL** in XAMPP.
3. phpMyAdmin → **Import** → `sql/elearning.sql` → *Go*.
4. If your MySQL `root` password is not empty, edit `config/config.php`:
   ```php
   define('DB_PASS', 'your_password');
   ```
5. (Optional but recommended) Get a Gemini API key from
   https://aistudio.google.com/apikey and paste it into `config/config.php`:
   ```php
   define('GEMINI_API_KEY', 'AIza…');
   define('GEMINI_MODEL',   'gemini-3-flash-preview');
   ```
   If left as the placeholder, the chat falls back to a friendly demo reply.
6. Open the app:

   👉 **http://localhost/elearning/public/login.index.php**

> Enable PHP cURL (it's on by default in XAMPP). The Gemini call is server-side
> so the API key never touches the browser.

## 🧭 Routing

Every request goes through `public/index.php?route=…`:

| Route                          | Method | Purpose                                      |
| ------------------------------ | ------ | -------------------------------------------- |
| `home`                         | GET    | Front home (hero + popular + featured)       |
| `listing`                      | GET    | Catalog with search / difficulty / sort      |
| `enroll&id=X`                  | GET    | Enroll + redirect to video                   |
| `watch&id=X`                   | GET    | Video page (player, chapters, AI chat)       |
| `progress`                     | POST   | JSON — saves `progress_seconds`              |
| `like&id=X`                    | GET    | +1 to `formations.likes`                     |
| `ai/chat`                      | POST   | JSON — proxies to Gemini                     |
| `login` / `logout`             | POST/GET | Session lifecycle                          |
| `admin`                        | GET    | Dashboard (stats + 4 charts + highlights)    |
| `admin/formations`             | GET    | CRUD list (cloud of videos + modals)         |
| `admin/formation/save`         | POST   | Create / update (handles MP4 upload)         |
| `admin/formation/delete&id=X`  | GET    | Delete                                       |

## 💬 How the AI chat works

`AiController::chat()` receives `{ formation_id, question }`, looks up the
formation, builds a teaching-assistant prompt (course title + description +
difficulty + tutor + the user question) and calls the Gemini
`generateContent` endpoint server-side via cURL. The response is sent back as
JSON. **No conversation memory is kept** — every question is independent, as
required.

In the UI, the chat lives next to the video on the right side, with three
suggestion chips (*Summarize · Prerequisites · Practice idea*) and a smooth
typing indicator.

## 🎨 Design system tokens

`public/assets/theme.css` exposes CSS variables:
`--primary` `#2563eb`, `--gradient`, `--bg`, `--surface`, `--shadow`,
`--radius`, etc. Reuse `.btn-brand`, `.btn-ghost`, `.btn-outline-brand`,
`.formation-card`, `.panel`, `.stat-card`, `.app-navbar`, `.app-footer`.

## ✅ Validation & security

- All output goes through `htmlspecialchars`.
- All SQL goes through PDO prepared statements.
- Server-side validation: `price` numeric ≥ 0, `difficulty ∈ {1,2,3}`,
  duration ≥ 0, MP4 only, chapter rows trimmed.
- Sessions hold only `user_id`, `role`, `name`. Admin actions check role.

## 👤 Default credentials

- **Admin** — click *Login as Admin* (no password; user `admin` is seeded).
- **Client** — type any name on the login page (existing names are reused).
