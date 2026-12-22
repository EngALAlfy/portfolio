# Portfolio

> [!NOTE]
> This is an older personal project, shared publicly as-is and free for anyone to use or learn from. It is no longer updated or maintained, and it does not reflect my current skills or the standard of my professional work, so please do not use it to evaluate me.

A personal portfolio website with an admin panel, built with Laravel. The admin panel manages the projects, skills, services, profile information and pages shown on the public site, and the site also exposes a small JSON API for the same content.

## Tech stack
- PHP, Laravel 8
- MySQL
- Livewire 2 for the admin panel screens
- AdminLTE and Bootstrap for the UI
- mcamara/laravel-localization (Arabic and English, with RTL support)
- spatie/laravel-backup for database backups
- cyrildewit/eloquent-viewable for visit counting
- Laravel Sanctum

## Features
- Projects with slug, description, cover image, extra images, demo and source links, private flag and display order
- Skills with a percentage level, services, and key/value profile information
- Static pages with a plain view
- Contact form that stores messages for review in the admin panel
- Dashboard with total, last-day and last-week unique visit counts
- User management, profile settings and panel settings (dark mode, theme, font, sidebar)
- Database backup list, download and restore screens
- Read-only JSON endpoints for projects, skills, info and pages, plus a contact endpoint

## Getting started
1. `composer install`
2. Create a `.env` file with your database settings
3. `php artisan key:generate`
4. `php artisan migrate --seed`
5. `php artisan storage:link`
6. `php artisan serve`
