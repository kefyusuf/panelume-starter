# Install Panelume Starter

The [Packagist Starter 2.0.3](https://packagist.org/packages/panelume/starter#v2.0.3) uses Laravel 12 and a local SQLite database. Use PHP 8.3 or later with PDO SQLite, Composer 2, and Node.js 20.19 or later in the 20.x line or 22.12 or later. The verified public build resolved [Core 2.0.3](https://packagist.org/packages/panelume/panelume#v2.0.3) and [Panelume UI 4.0.0](https://www.npmjs.com/package/@panelume/ui/v/4.0.0).

Follow the [README quick start](../README.md) to install the package, build assets, and run the local server. Composer configures the application and migrates SQLite without creating a user account.

## Create the first administrator

Run these commands in the Starter directory. The first prompts for a password. The second prints the new user's database ID.

```bash
php artisan panelume:make-user --name="Panel Admin" --email=admin@example.test
php artisan tinker --execute="echo \App\Models\User::query()->where('email', 'admin@example.test')->value('id');"
```

In [`config/fastpanel.php`](../config/fastpanel.php), add that integer ID to the initially empty `admin_user_ids` list. This example uses an ID of `1`.

```php
'admin_user_ids' => [1],
```

Clear any cached configuration.

```bash
php artisan config:clear
```

Open [the login page](http://127.0.0.1:8000/admin/login) and sign in with the email and password you chose. The dashboard is available at `/admin/dashboard`.

## Populate a disposable demo

Run `php artisan db:seed` on a fresh local demo database to create sample posts, orders, and the `admin@example.com` fixture with password `password`. To sign in as the fixture in that local demo, look up its ID with the same query and admit it through `admin_user_ids`. Keep these credentials in disposable local environments.

For an existing Laravel application, see the [Core installation guide](https://github.com/kefyusuf/panelume-core/blob/main/docs/installation.md).
