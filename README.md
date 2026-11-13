# ApnaJobHai – Landing Page

A responsive job portal landing page built using **Laravel, PHP, Blade, HTML, CSS and JavaScript**.

## About the Project

ApnaJobHai is a job portal landing page designed to present job-related services and provide visitors with an easy way to explore the platform.

The project includes interactive forms and backend functionality for handling user enquiries, chatbot conversations and newsletter subscriptions.

## Features

- **Responsive Landing Page:** User-friendly layout for different screen sizes.
- **Career Enquiry Form:** Visitors can submit their details and enquiries.
- **Database Integration:** Submitted career enquiries are stored in the database.
- **Email Integration:** Enquiry details are also sent to the configured email address.
- **Chatbot Integration:** Chatbot functionality for visitor interaction.
- **Chatbot Data Storage:** Chatbot conversations and messages are handled through backend functionality.
- **Newsletter Subscription:** Visitors can subscribe through the subscription form.
- **Blog Section:** Blog listing and individual blog detail pages.

## Tech Stack

- **Backend:** PHP, Laravel
- **Frontend:** HTML, CSS, JavaScript, Blade
- **Database:** SQLite / Laravel-supported database configuration
- **Email:** Laravel Mail
- **Package Management:** Composer, npm

## Project Structure

- `app/Http/Controllers/` – Application controllers
- `app/Models/` – Application models
- `resources/views/` – Blade templates
- `public/css/` – Stylesheets
- `public/images/` – Website images and assets
- `routes/` – Application routes
- `config/` – Laravel configuration

## Local Setup

1. Clone the repository:

   ```bash
   git clone https://github.com/12srishti34/ApnaJobHai-Landing-Page.git
   ```

2. Navigate to the project folder:

   ```bash
   cd ApnaJobHai-Landing-Page
   ```

3. Install PHP dependencies:

   ```bash
   composer install
   ```

4. Create your environment file:

   ```bash
   cp .env.example .env
   ```

5. Generate the application key:

   ```bash
   php artisan key:generate
   ```

6. Configure your database and email settings in `.env`.

7. Run database migrations after configuring the required database:

   ```bash
   php artisan migrate
   ```

8. Start the Laravel development server:

   ```bash
   php artisan serve
   ```

## Important Notes

- Database files and credentials are not included in this repository.
- Email functionality requires valid SMTP or mail service configuration.
- Database-backed features require the appropriate tables and database configuration.
- This repository contains the landing page project, not the complete ApnaJobHai website.

## Author

**Srishti Chadha**
