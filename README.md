# DpointGroup Website

PHP website for DpointGroup featuring user registration, login, contact form, payment flow, and an admin dashboard.

## Features

- landing page for DpointGroup services
- user registration and login
- admin login and order dashboard
- contact form
- service pages for web development, online marketing, events, domaining, advertising support, and training

## Tech Stack

- PHP
- MySQL
- HTML/CSS
- JavaScript

## Project Structure

- `index.php`: main landing page
- `regirstration.php`: user registration page
- `login1.php`: user login page
- `adminlogin.php`: admin login page
- `dashboard.php`: admin dashboard
- `payment.php`: payment form page
- `test.php`: order submission handler
- `receipt.php`: receipt page
- `userinformation.php`: contact form handler

## Database Requirements

This project expects at least the following databases and tables:

- database `sign_up`
- table `usersign`
- table `orders`
- database `Mycontactdata`
- table `visitorinfo`

## Local Setup

1. Place the project inside your local web server directory.
2. Create the required MySQL databases and tables.
3. Check the database credentials in `database.php` and `userinformation.php`.
4. Start Apache and MySQL from XAMPP, WAMP, Laragon, or another local server.
5. Open `index.php` in your browser.

## Notes

- Admin access is currently restricted to the email defined in `adminlogin.php`.
- PHP was not available in the current terminal environment, so runtime testing was not executed here.

## Demo Video

- `Demo.mp4` is included in this repository for a quick project walkthrough.
