# Sri Lankan Real Estate Platform

A complete, professional, modern and responsive real estate property marketplace for Sri Lanka.

## Technology Stack

- Backend: Laravel 13
- PHP: 8.4+
- Frontend: Laravel Blade, Livewire, Tailwind CSS, Alpine.js
- Database: MySQL
- Icons: Lucide Icons

## Installation

1. Clone the repository
2. Install PHP dependencies: `composer install`
3. Install Node dependencies: `npm install`
4. Copy `.env.example` to `.env` and configure database credentials
5. Generate app key: `php artisan key:generate`
6. Run migrations: `php artisan migrate`
7. Run seeders: `php artisan db:seed`
8. Create storage link: `php artisan storage:link`
9. Build assets: `npm run build`
10. Start server: `php artisan serve`

## Admin Credentials

- Email: admin@example.com
- Password: password123 (configurable via ADMIN_PASSWORD env)

## Features

- Public website with property search, filtering, and details
- Customer property submission with admin approval workflow
- Admin dashboard with statistics
- Complete CMS (logo, advertisements, homepage, settings)
- Sri Lankan location management (9 provinces, 25 districts, DS divisions)
- Customer inquiry management
- SEO (sitemap, robots.txt)
- Responsive design

## License

MIT
