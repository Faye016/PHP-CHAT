# PHP Chat App

A simple chat app built with plain PHP, MySQL and JavaScript. No frameworks.

## Features

- Messages are saved in a MySQL database
- New messages appear without refreshing, using AJAX polling every 1.5 seconds
- PDO prepared statements to prevent SQL injection
- Messages are displayed as text, so HTML and scripts are not run

## Requirements

- PHP 7.4 or newer with `pdo_mysql` and `mbstring`
- MySQL or MariaDB
- [XAMPP](https://www.apachefriends.org/) includes everything above

## Setup

1. Copy or clone this project into `C:\xampp\htdocs\chat`.
2. Start **Apache** and **MySQL** in the XAMPP control panel.
3. Open `http://localhost/phpmyadmin` and import `schema.sql`.
4. If your MySQL login differs from `root` with no password, edit `db.php`.
5. Open `http://localhost/chat/`.

## Testing

Open the app in a normal window and an Incognito window. Use a different name in each and send a message. It should appear in the other window within about 2 seconds.

## Project structure

| File | Purpose |
|---|---|
| `index.php` | Chat page and AJAX code |
| `api.php` | Saves and returns messages |
| `db.php` | Database connection settings |
| `schema.sql` | Creates the database and table |

## Troubleshooting

| Problem | Fix |
|---|---|
| `localhost refused to connect` | Start Apache in XAMPP |
| MySQL port 3306 in use | Stop the other MySQL service in `services.msc` |
| `Access denied for user 'root'` | Set the correct password in `db.php` |
| `Connection lost` in the app | Check that MySQL is running and `schema.sql` was imported |

## Limitations

This is a learning project. It has no user accounts, so anyone can use any name, and it has no rate limiting. Don't deploy it publicly as is.
