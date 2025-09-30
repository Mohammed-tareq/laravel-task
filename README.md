<p align="center"><b>Laravel Users Management (Dark Theme)</b></p>

### What is this?
A small Laravel module to manage users with a clean black/dark UI.

### Features
- Dark UI (Tailwind class-based dark mode)
- Users list with Name, Email, Role
- Actions: View, Edit, Delete (with confirmation)
- User details page (avatar, name, email)

### Quick start
1) Install
```bash
composer install
npm install
```
2) Env setup
```bash
cp .env.example .env
php artisan key:generate
```
Edit `.env` for your database.

3) Database
```bash
php artisan migrate --seed
```

4) Run
```bash
npm run dev    # or: npm run build
php artisan serve
```
Open `http://127.0.0.1:8000`. Register/login, then go to `/users`.

### Tech
- Laravel 10+
- Tailwind CSS + @tailwindcss/forms
- Vite

### Routes (resource)
```php
Route::middleware('auth')->group(function () {
    Route::resource('users', App\Http\Controllers\AdminController::class);
});
```

### Controller actions
- `index()` list users (non-admin)
- `show($id)` user details
- `create()/store()` create user
- `destroy($id)` delete user

### Key changes
- `tailwind.config.js`: `darkMode: 'class'`
- `resources/views/layouts/app.blade.php`: force dark on body, black background
- `resources/views/admin/index.blade.php`: dark table + action icons
- `resources/views/admin/show.blade.php`: dark card + back button

### Tips
- If styles don’t update, ensure Vite is running and files are saved
- Production build: `npm run build`

### License
MIT (project changes). Laravel: MIT.
