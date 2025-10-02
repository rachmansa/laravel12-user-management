# Laravel 12 + Livewire Starter Kit + User Management

## Introduction

This project is a **starter application** built with **Laravel 12** and the [Livewire Starter Kit](https://github.com/laravel/livewire-starter-kit).  
It provides a modern, production-ready foundation for building Laravel apps with **real-time interactivity** using Livewire, and includes a **User Management system** out of the box.

Key features:

-   🔑 Authentication & registration
-   👤 User management (CRUD)
-   ⚡ Livewire components with real-time validation
-   🎨 TailwindCSS styling
-   📦 Easy to extend for roles/permissions or other features

Livewire is a powerful way of building dynamic, reactive UIs using just PHP and Blade — no need for a heavy SPA framework.

## Tech Stack

-   [Laravel 12](https://laravel.com/) – PHP framework
-   [Livewire 3](https://livewire.laravel.com/) – Reactive UI
-   [TailwindCSS](https://tailwindcss.com/) – Modern styling
-   MySQL / PostgreSQL – Database

## Installation

Clone the repository and install dependencies:

```bash
git clone https://github.com/rachmansa/laravel12-user-management.git
cd laravel12-user-management

composer install
npm install && npm run dev
cp .env.example .env
php artisan key:generate
```
