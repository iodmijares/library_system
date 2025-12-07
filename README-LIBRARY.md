Library Management System Setup

Quick steps to run locally (Windows/Laragon):

1. Install dependencies

   Run in project root:

   ```bash
   composer install
   npm install
   npm run build
   ```

2. Configure `.env` with your DB credentials and APP_KEY.

3. Run migrations:

   ```bash
   php artisan migrate
   ```

4. Create public storage symlink so uploaded images are accessible:

   ```bash
   php artisan storage:link
   ```

5. Start the server:

   ```bash
   php artisan serve
   ```

Notes:
- The app uses Tailwind via CDN in the simple layout; replace with compiled assets if you prefer.
- Default avatar is `public/images/default-avatar.svg`.
- The users table is altered via migration to add `user_id`, `middlename`, and `profile_picture`.
