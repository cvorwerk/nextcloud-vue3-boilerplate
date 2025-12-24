# Nextcloud Vue 3 Boilerplate (Vite + PHP 8.3)

A modern, "batteries-included" boilerplate for developing Nextcloud apps using **Vue 3 (Composition API)**, **Vite**, and **PHP 8.3**.

Designed for **Nextcloud 33+**. It implements the latest standards, including strict typing, the new Controller/API pattern, and database migrations.

## 🚀 Features

* **Frontend:** Vue 3 (Composition API), Vite 5+, and `@nextcloud/vue` components.
* **Build System:** Configured to compile Assets directly into the app root (no complex symlinking required).
* **Backend:** PHP 8.3 with strict types.
* **Database:** Full example of the Entity -> Mapper -> Service -> Controller pattern.
* **Migrations:** Versioned database migrations (no legacy `database.xml`).
* **API:** RESTful API implementation for frontend communication.

## 🛠 Prerequisites

* **Nextcloud:** Version 33 or higher.
* **PHP:** Version 8.3+.
* **Node.js:** Version 20 (LTS) or 22 (LTS) is recommended.
* *Note: Bleeding edge Node (v24+) might require specific overrides in `package.json`.*


## 📦 Installation

1. **Clone the repository** into your Nextcloud `apps` or `apps-extra` directory:
```bash
cd /path/to/nextcloud/apps-extra/
git clone https://github.com/cvorwerk/nextcloud-vue3-boilerplate.git todo_boilerplate

```

2. **Install JavaScript dependencies:**
```bash
cd todo_boilerplate
npm install

```

3. **Build the frontend assets:**
```bash
npm run build

```

4. **Enable the app in Nextcloud:**
```bash
# Go back to nextcloud root
cd ../..
php occ app:enable todo_boilerplate

```

## 💻 Development Workflow

### Frontend (Vue)

To watch for changes and rebuild automatically during development:

```bash
npm run dev

```

*Note: This runs Vite in watch mode. You still need to reload the browser page to see changes.*

### Backend (PHP)

If you modify the database schema (in `lib/Migration/`), you must update the app:

```bash
php occ app:update todo_boilerplate

```

## 📂 Project Structure

```text
/
├── appinfo/
│   ├── info.xml           # App metadata & navigation registration
│   └── routes.php         # API & Page routing
├── lib/
│   ├── Controller/        # API endpoints & Page rendering
│   ├── Db/                # Database Entities & Mappers (QBMapper)
│   ├── Migration/         # Database schema versions
│   └── Service/           # Business logic
├── src/
│   ├── main.js            # Vue entry point
│   ├── App.vue            # Main Vue component
│   └── ...                # Your Vue components
├── templates/
│   └── index.php          # PHP wrapper that loads the Vue app
└── vite.config.js         # Build configuration

```

## ⚠️ Troubleshooting / Common Issues

**1. "MIME type conflict" or 404 on CSS files**
If you see errors about CSS files being blocked due to MIME types in the browser console, you are likely in debug mode and missing the profiler.

* **Fix:** Run `php occ app:enable profiler`.

**2. "Class not found" or 500 Server Errors**
If you see a 500 error when fetching data:

* Check `data/nextcloud.log`.
* Ensure you ran `php occ app:update todo_boilerplate` if you changed the database.
* Ensure your classes use the correct namespaces (e.g., `OCP\IDBConnection` instead of the old `OCP\DB\IDBConnection`).

**3. Build errors with Node 24+**
Some Nextcloud libraries strictly require older Node versions.

* **Fix:** Use `nvm use 20` to switch to an LTS version of Node.js.

## 📜 License

This project is licensed under the AGPLv3 License - see the LICENSE file for details.
