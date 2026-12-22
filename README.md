# Computer Catalogue Website Demo

A PHP and MySQL website for browsing a catalogue of computers stored in a database. Visitors can browse, search and filter desktops and laptops and view their full specs. Members who register and log in can also rate computers and keep a wishlist.

![Home page](Screenshots/01-home.jpg)

## Features

- **Home page** with an image carousel and the most popular items
- **Browse and search** computers by name
- **Advanced search**: filter by brand and type, and sort the results (members' choices are remembered with cookies)
- **Details page** for each computer with full specs, a description and its overall rating
- **Registration and login**, with Blowfish-hashed salted passwords and a "Remember Me" option
- **Members area** with star ratings, a wishlist, and a session that times out after 15 minutes of inactivity

## Built with

- PHP (PDO)
- MySQL / MariaDB
- Bootstrap 5, Bootstrap Icons and Font Awesome
- XAMPP for local development

## Screenshots

### Browsing and searching

| Search | Advanced search |
| --- | --- |
| ![Search](Screenshots/02-search.jpg) | ![Advanced search](Screenshots/03-advanced-search.jpg) |
| **Filtered results (Lenovo laptops)** | **Computer details** |
| ![Filtered results](Screenshots/04-advanced-search-filtered.jpg) | ![Details](Screenshots/05-details.jpg) |

### Accounts

| Register | Login |
| --- | --- |
| ![Register](Screenshots/06-register.png) | ![Login](Screenshots/07-login.png) |
| **Member home page** | **After logging out** |
| ![Member home](Screenshots/08-member-home.jpg) | ![Logged out](Screenshots/13-logout.png) |

### Wishlist and ratings

| Empty wishlist | Item added to wishlist and rated |
| --- | --- |
| ![Empty wishlist](Screenshots/09-wishlist-empty.png) | ![Added to wishlist](Screenshots/10-wishlist-added.jpg) |
| **Wishlist** | **Item removed from wishlist** |
| ![Wishlist](Screenshots/11-wishlist.jpg) | ![Removed from wishlist](Screenshots/12-wishlist-removed.jpg) |

## Database

The `computer_db` database has four tables: `computer`, `user`, `ratings` and `favorite` (the wishlist).

![Database diagram](Database/Database_Screenshot.png)

## Running it locally

1. Install [XAMPP](https://www.apachefriends.org/) and start **Apache** and **MySQL**.
2. Copy this repository into `C:\xampp\htdocs\` (for example as `C:\xampp\htdocs\Project`).
3. Open phpMyAdmin at <http://localhost/phpmyadmin>, create a database named `computer_db`, and import [`Database/computer_db.sql`](Database/computer_db.sql).
4. Go to <http://localhost/Project/Home.php>.

The connection settings are in [`src/Database_PDO.php`](src/Database_PDO.php). They default to XAMPP's `root` user with no password.

Two demo accounts are included in the database: `demo` / `demo` and `test` / `test`.

## Project structure

```
├── Home.php, Search.php, Details.php   Pages for visitors
├── Login.php, Register.php             Accounts
├── Member/                             Pages for logged-in members (wishlist, ratings, logout)
├── src/                                Classes for computers, users, ratings, wishlist, sorting and the database connection
├── includes/Bootstrap.php              Shared CSS and JavaScript links
├── css/                                Star rating styles
├── Images/                             Computer and banner images
├── Database/                           SQL dump and database diagram
└── Screenshots/                        Screenshots of the website
```
