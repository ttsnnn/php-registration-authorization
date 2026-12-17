# PHP Registration and Authorization

A PHP and JavaScript laboratory project demonstrating user registration, authorization, form validation, browser storage, and interactive page customization.

## Technologies

- PHP
- JavaScript
- HTML5
- CSS3
- Web Storage API (`localStorage`, `sessionStorage`)
- DOM API

## Features

### User Registration
- Registration form with name, email, password, password confirmation, phone number, and role fields.
- Client-side form validation.
- Password confirmation.
- Name validation using regular expressions.
- Temporary form data storage in `localStorage`.
- Automatic restoration of previously entered name and email.
- Form reset with confirmation dialog.

### Authorization
- Authorization form with email and password fields.
- Automatic filling of credentials saved during registration.
- Client-side comparison of entered credentials with values stored in `localStorage`.

### Page Customization
- Switching between light and dark themes.
- Changing the page font size.
- Setting a custom background image using an image URL.
- Displaying modal notifications.
- Dragging the modal window around the page.

### Browser Storage
- `localStorage` for storing registration data and temporary form values.
- `sessionStorage` for storing the session start time.

## Project Structure

```text
php-registration-authorization/
├── registration.php
├── authorization.php
├── styles.css
└── README.md
```

## Running the Project

1. Install XAMPP or another local PHP development environment.
2. Place the project folder inside the web server's document root (e.g. `htdocs` in XAMPP).
3. Start Apache.
4. Open the following pages in your browser:

   - `http://localhost/php-registration-authorization/registration.php`
   - `http://localhost/php-registration-authorization/authorization.php`

## Academic Context

Developed as part of university laboratory work to practice PHP form handling, JavaScript interaction, browser storage, client-side validation, and DOM manipulation.
