# E-commerce Platform

A robust and scalable e-commerce platform built with the Laravel framework. This application provides a foundation for managing products, categories, and subcategories, complete with user authentication and a modern frontend stack.

## Overview

This project is a web application designed to serve as the backend and administrative interface for an online store. It allows administrators to perform CRUD (Create, Read, Update, Delete) operations on the core components of an e-commerce site. The frontend is built using Blade templates, styled with Tailwind CSS, and compiled with Vite.

## Features

- **User Authentication:** Secure user registration and login system.
- **Category Management:** Full CRUD functionality for product categories.
- **Subcategory Management:** Full CRUD functionality for product subcategories, linked to parent categories.
- **Product Management:** Full CRUD functionality for products, which can be assigned to categories and subcategories.
- **Database Migrations:** Pre-defined database schema and migrations for easy setup.
- **Database Seeders:** Seeders to populate the database with initial data for testing and development.
- **Service Layer:** Business logic is neatly organized into a service layer for better maintainability.
- **Modern Frontend:** Styled with Tailwind CSS and uses Vite for fast asset bundling.

## Technology Stack

- **Backend:** PHP, Laravel
- **Frontend:** JavaScript, Blade, Tailwind CSS, Vite
- **Database:** PostgreSQL (or other Laravel-supported databases)
- **Dependency Management:** Composer (PHP), NPM (JS)

## Installation Guide

Follow these steps to get the project up and running on your local machine.

### Prerequisites

- PHP (>= 8.2)
- Composer
- Node.js & NPM
- A database server (e.g., MySQL, PostgreSQL)

### Steps

1.  **Clone the repository:**
    ```bash
    git clone https://github.com/sagorsarker04/bangla-puzzle-task.git
    cd EcommercePlatform
    ```

2.  **Install PHP dependencies:**
    ```bash
    composer install
    ```

3.  **Install JavaScript dependencies:**
    ```bash
    npm install
    ```

4.  **Set up the environment file:**
    Copy the example environment file and generate the application key.
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```

5.  **Configure your database:**
    Open the `.env` file and update the database connection details (`DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).
    ```ini
    DB_CONNECTION=pgsql
    DB_HOST=localhost
    DB_PORT=5432
    DB_DATABASE=ecommerce
    DB_USERNAME=postgres
    DB_PASSWORD=123
    ```

6.  **Run database migrations and seeders:**
    This will create the necessary tables and populate them with initial data.
    ```bash
    php artisan migrate --seed
    ```

7.  **Build frontend assets:**
    ```bash
    npm run dev
    ```
    *Keep this running for development. For production, use `npm run build`.*

8.  **Start the development server:**
    ```bash
    php artisan serve
    ```
    The application will be available at `http://127.0.0.1:8000`.

## Usage

After installation, you can navigate to `http://127.0.0.1:8000` in your web browser. You can register a new user account or use any seeded user data to log in and begin managing products, categories, and subcategories.