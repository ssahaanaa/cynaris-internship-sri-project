# LocalKart Groceries

A grocery shopping web application built using Laravel. LocalKart aims to make everyday grocery shopping simple and convenient by allowing customers to browse products, manage their shopping cart, and place orders.

## Project Overview

LocalKart is a neighbourhood grocery store platform designed for customers to explore everyday essentials online. The application is being developed as part of a Full Stack Development internship project.

## Features

### Current Implementation

- Home page with a clean and responsive layout.
- Product listing page.
- Shopping cart page.
- Navigation between core pages.
- Blue-themed user interface.
- Reusable Blade layout and navigation components.

### Planned Features

- Customer registration and login.
- Product management for administrators.
- Add, edit, and delete products.
- Product image uploads.
- Session-based shopping cart.
- Order placement with Cash on Delivery.
- Order confirmation emails.

## Technology Stack

- **Backend:** PHP, Laravel
- **Frontend:** HTML, CSS, JavaScript, Blade
- **Database:** MySQL
- **Development Environment:** XAMPP
- **Version Control:** Git and GitHub

## Project Structure

```text
localkart-groceries/
├── app/
├── bootstrap/
├── config/
├── database/
├── public/
│   └── css/
│       └── style.css
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php
│       ├── includes/
│       │   └── navbar.blade.php
│       ├── products/
│       │   └── index.blade.php
│       ├── cart/
│       │   └── index.blade.php
│       └── home.blade.php
├── routes/
│   └── web.php
├── .env.example
├── artisan
└── composer.json
```

## Installation and Setup

### Prerequisites

- PHP
- Composer
- MySQL
- XAMPP
- Node.js and npm

### Steps

1. Clone the repository:

```bash
git clone https://github.com/ssahaanaa/cynaris-internship-sri-project.git
```

2. Navigate to the Laravel project:

```bash
cd cynaris-internship-sri-project/localkart-groceries
```

3. Install PHP dependencies:

```bash
composer install
```

4. Create the environment file:

```bash
cp .env.example .env
```

On Windows PowerShell, use:

```powershell
Copy-Item .env.example .env
```

5. Generate the application key:

```bash
php artisan key:generate
```

6. Start the Laravel development server:

```bash
php artisan serve
```

7. Open the application:

```text
http://127.0.0.1:8000
```

## Project Status

**Week 1 – UI Skeleton:** Implemented.

Backend functionality, database integration, authentication, product management, and checkout are planned for subsequent development stages.

## Author

Developed as part of a Full Stack Development Internship project.
