# Portfolio Website

This is a **personal portfolio website** built using **Laravel**.  
It showcases my work, skills, and blog posts in a clean and professional layout.

![preview img](portfolio.png)

## Sections

The website includes the following sections:

- **Home** – Landing page with introduction and overview.  
- **About** – Information about me, my skills, and experience.  
- **Services** – Services I offer.  
- **Portfolio** – My completed projects and work samples.  
- **Our Blog** – Blog posts and articles.  
- **Contact Me** – Contact form to reach out.

## Tech Stack

- **Backend:** Laravel (PHP)  
- **Frontend:** HTML, CSS, JavaScript, Bootstrap (or Tailwind if used)  
- **Database:** MySQL (or SQLite if used)

## Installation

1. Clone the repository:

   ```bash
   https://github.com/Ifam0605/Portfolio-Website-With-Laravel-Project.git
   
2. Navigate into the project:

    ```bash
    cd portfolio-website

3. Install dependencies:

     ```bash
     composer install
     npm install
     npm run dev

4. Copy the .env.example file to .env and configure your database:
     ```bash
     cp .env.example .env
     php artisan key:generate

5. Run migrations:

   ```bash
   php artisan migrate

6. Start the development server:
    ```bash
    php artisan serve
