# Personal Portfolio

IT 110 (Web Systems and Technologies) final project.

A public portfolio page with a private area where the owner adds, edits and
deletes projects. Changes appear on the public page after a refresh.

![Public portfolio](docs/screenshots/public-portfolio.jpg)

![Manage Projects](docs/screenshots/manage-projects.jpg)

## Built with

- Laravel 13 with the Vue starter kit and Inertia
- Vue 3 and Tailwind CSS
- FormKit for the project form, Axios for its requests
- SQLite

## What you need

- PHP 8.4.1 or newer and Composer ([Laravel Herd](https://herd.laravel.com) includes both)
- Node.js 22 or newer
- Git

## Set up

Run these inside the project folder, in this order.

1. Install the packages.

    ```
    composer install
    npm install
    ```

2. Create the settings file, the app key and the empty database file.

    ```
    php -r "copy('.env.example', '.env');"
    php artisan key:generate
    php -r "touch('database/database.sqlite');"
    ```

3. Choose the demo owner's sign-in. Open `.env` and fill in the last lines.
   Seeding stops with a message if the password is empty.

    ```
    OWNER_EMAIL=owner@example.com
    OWNER_PASSWORD=choose-a-password
    ```

4. Create the tables, the owner account and the first two projects.

    ```
    php artisan migrate --seed
    ```

5. Build the pages and start the site.

    ```
    npm run build
    php artisan serve
    ```

6. Open <http://127.0.0.1:8000>.

## Database

The project uses SQLite, so there is no database server to install. All data is
in `database/database.sqlite`, which is not included in the repository. The
migrations and seeders create it.

| Table      | Purpose                                                      |
| ---------- | ------------------------------------------------------------ |
| `projects` | `title`, `description`, `category`, `project_url` (optional) |
| `users`    | Starter kit accounts, plus `is_owner`                        |

## Demo owner account

1. Go to <http://127.0.0.1:8000/login>.
2. Sign in with the `OWNER_EMAIL` and `OWNER_PASSWORD` you set in `.env`.
3. Open **Manage Projects** in the sidebar.

To change the password, edit `.env` and run `php artisan db:seed` again.

Accounts made on the Register page are normal users. They cannot manage
projects.

## How access is protected

- `routes/web.php`: every project route needs `auth` and `can:manage-projects`.
- `app/Providers/AppServiceProvider.php`: the `manage-projects` rule allows only
  the owner.
- `app/Http/Requests/ProjectRequest.php`: checks the owner again and validates
  the form.

## Browser checks

| Check                                       | Result                                    |
| ------------------------------------------- | ----------------------------------------- |
| Add a project, refresh the public page      | The project appears                       |
| Edit a project, refresh the public page     | The change appears                        |
| Delete a project, refresh the public page   | The project is gone                       |
| Submit without a title                      | "Title is required." and nothing is saved |
| Open Manage Projects while signed out       | Sent to the login page                    |
| Open Manage Projects as a non-owner         | 403, access denied                        |
| Phone (375 px) and desktop (1280 px) widths | Readable, no sideways scrolling           |

## Automated tests

```
php artisan test
```
