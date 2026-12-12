# Robin Karmakar | Developer Portfolio

A responsive, dark-themed personal portfolio website for **Robin Karmakar**, a Full Stack Developer working with Flutter and Laravel. Built with Laravel 12, Blade, Tailwind CSS and vanilla JavaScript.

## Features

- Single-page layout: Hero, About, Technical Skills, Featured Projects, Education and Contact
- Premium dark design with gold accents (Playfair Display headings, Inter body text)
- Fully responsive for mobile, tablet and desktop
- Mobile navigation menu with scroll-spy highlighting of the active section
- Smooth scrolling and subtle scroll-reveal animations (respects "reduce motion")
- Contact form with Laravel server-side validation, CSRF protection, honeypot spam trap and rate limiting
- Messages are sent by email only. Nothing is stored in a database
- Form submits without a page reload (falls back to a normal submit if JavaScript is off)
- Download CV button that appears only when the PDF exists
- Social links and optional sections that appear only when real data is provided

## Tech Stack

- PHP 8.2+
- Laravel 12
- Blade templates
- Tailwind CSS v4 (via Vite)
- Vanilla JavaScript
- No database required for the site itself

## Projects Featured

| Project | Type | Technologies | Status |
|---|---|---|---|
| Dokandar | Shop management & POS app | Flutter, Dart, Firebase | Completed |
| MUSICO | Online & local music player | Flutter, Dart | Completed |
| VÉNORA | Fashion e-commerce website | Laravel, PHP, MySQL, Blade, Tailwind CSS | Under development |

## Getting Started

### Requirements

- PHP 8.2 or higher
- Composer
- Node.js 18 or higher and npm

### Installation

```bash
git clone https://github.com/robin-karmakar/robin-portfolio.git
cd robin-portfolio

composer install
npm install
```

Create your environment file, using the command for your terminal:

```bash
# macOS / Linux / Git Bash
cp .env.example .env
```

```powershell
# Windows PowerShell
Copy-Item .env.example .env
```

```bat
:: Windows Command Prompt
copy .env.example .env
```

Then generate the application key:

```bash
php artisan key:generate
```

### Run in development

Use two terminals:

```bash
# Terminal 1: Laravel server
php artisan serve

# Terminal 2: Vite (compiles Tailwind CSS and JavaScript)
npm run dev
```

Open http://127.0.0.1:8000

### Build for production

```bash
npm run build
```

## Configuration

### Portfolio content

Almost all content is edited in one file: `config/portfolio.php`.

- Name, title, intro text and availability badge
- Social links (GitHub, LinkedIn, email, phone). Set a value to `null` to hide it
- About text, skills, education and featured projects
- Project links: `github`, `demo` and `download`. Set to `null` to hide that button

After changing config or views, clear the caches:

```bash
php artisan config:clear
php artisan view:clear
```

### Assets

These files live inside the `public/` folder. The site falls back gracefully if one of them is missing, for example when someone clones the repository without the images.

| Asset | Path | Status | If missing |
|---|---|---|---|
| Profile photo | `public/images/profile.jpg` | Included | An "RK." monogram is shown in the hexagon frame |
| CV (PDF) | `public/cv/Robin_CV.pdf` | Included | The Download CV buttons are hidden |
| Dokandar screenshots | `public/images/projects/dokandar-1.*` and `dokandar-2.*` | Included | A "Screenshot coming soon" placeholder is shown |
| MUSICO screenshots | `public/images/projects/musico-1.*` and `musico-2.*` | Included | A "Screenshot coming soon" placeholder is shown |
| VÉNORA screenshot | `public/images/projects/venora.*` | Included | A "Screenshot coming soon" placeholder is shown |

Supported screenshot formats: `.png`, `.jpg`, `.jpeg` and `.webp` (replace `*` with your extension). The profile photo and CV paths are set by `profile_photo` and `cv_file` in `config/portfolio.php`.

### Contact form email

The contact form sends an email through Laravel Mail. The current configuration uses **Gmail SMTP**. Set the values in your `.env` file (never commit this file):

```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-gmail-address@gmail.com
MAIL_PASSWORD=your-16-character-app-password
MAIL_FROM_ADDRESS="your-gmail-address@gmail.com"
MAIL_FROM_NAME="${APP_NAME}"

CONTACT_RECIPIENT_EMAIL=your-gmail-address@gmail.com
```

Gmail setup notes:

- Turn on 2-Step Verification for the Google account, then create an **App Password**. Your normal Gmail password will not work.
- Paste the 16-character App Password without spaces.
- `MAIL_FROM_ADDRESS` should be the same Gmail address, otherwise Gmail may reject the message.
- Some free hosting providers block SMTP ports. If emails fail after deployment, use an HTTP-based email service instead.

Optional: Mailtrap for development

[Mailtrap Email Testing](https://mailtrap.io) is a good way to test the form without sending real emails. Its sandbox inbox catches messages but does not deliver them to a real mailbox. To use it, only change the `.env` values (no code changes are needed):

```env
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your-mailtrap-username
MAIL_PASSWORD=your-mailtrap-password
```

General notes:

- If `MAIL_MAILER` is `log` or the recipient is empty, the form shows an error instead of pretending the message was sent.
- If sending fails, the visitor sees an error and the details are written to `storage/logs/laravel.log`.
- After editing `.env`, run `php artisan config:clear` and restart `php artisan serve`.

## Project Structure

```
app/
  Http/
    Controllers/ContactController.php   Handles the contact form
    Requests/ContactRequest.php         Validation rules
  Mail/ContactMessageMail.php           The email sent to the owner
config/
  portfolio.php                         All portfolio content
resources/
  css/app.css                           Design tokens and shared styles
  js/                                   navbar.js, contact.js, reveal.js
  views/
    layouts/app.blade.php               Base layout
    home.blade.php                      Assembles the page sections
    emails/contact.blade.php            Email template
    components/                         navbar, footer, icon, cards
      sections/                         hero, about, skills, projects, education, contact
routes/web.php                          Home page and contact form routes
```

## Security Notes

- `.env` is listed in `.gitignore` and must never be committed
- `.env.example` contains variable names only, with no real credentials
- Never share your Gmail App Password or Mailtrap credentials. If one is exposed, revoke it and create a new one
- Contact form input is validated on the server and escaped in the email
- The form is rate limited (5 submissions per 10 minutes per visitor)

## Author

**Robin Karmakar**
Full Stack Developer (Flutter and Laravel)

- GitHub: [robin-karmakar](https://github.com/robin-karmakar)
- LinkedIn: [robin-karmakar01](https://www.linkedin.com/in/robin-karmakar01)
