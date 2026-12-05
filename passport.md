1. composer require laravel/passport
2. php artisan vendor:publish --tag=passport-migrations
3. php artisan migrate
4. php artisan passport:keys
5. php artisan passport:client --personal
6. php artisan optimize:clear

### Notas rápidas para tu documento interno
* Si en un proyecto nuevo ejecutas `php artisan install:api --passport` y `routes/api.php` **no existe** todavía, ese comando ya deja gran parte armada; si ya existe `routes/api.php` y se detiene antes de publicar migraciones, usa `php artisan vendor:publish --tag=passport-migrations` y luego `php artisan migrate`[cite: 3].
* Recuerda verificar que el modelo `User` use el trait `Laravel\Passport\HasApiTokens` (e implemente `Laravel\Passport\Contracts\OAuthenticatable` según la versión de Passport) y que `config/auth.php` tenga el guard `api` apuntando al driver `'passport'`.
* `php artisan passport:client --personal` solo necesitas correrlo una vez por entorno/base de datos para habilitar `$user->createToken(...)`.
