# PHP Mini Blog

A lightweight, flat-file blog web application built with vanilla **PHP**, **HTML5**, and **CSS3**. It uses a structured JSON file (`posts.json`) for data persistence, allowing you to create, read, and delete blog posts without needing an external database engine.

---

## Features

- **No Database Required:** Stores all blog data in a lightweight, flat-file `posts.json` with exclusive file locking (`LOCK_EX`).
- **Post Management (CRD):** Create, list, view individual articles, and delete posts with confirmation prompts.
- **XSS Protection:** Escapes user-generated HTML output using `htmlspecialchars()`.
- **Clean & Responsive UI:** Minimalist styling powered by vanilla CSS3 (`style.css`).
- **Instant Local Deployment:** Runs out of the box with PHP's built-in development server.

---

## Tech Stack

- **Backend:** PHP 8 (Native)
- **Data Storage:** JSON (`posts.json`)
- **Frontend:** HTML5, CSS3 (`style.css`)
- **Version Control:** Git, GitHub

---

## Project Structure

```text
php-mini-blog/
├── index.php        # Main entry point: displays the list of published posts
├── post.php         # Single post view: displays the full content of an article
├── new_post.php     # Form page for creating and submitting a new post
├── save_post.php    # Server-side handler for validating and saving posts to posts.json
├── delete.php       # Server-side handler for deleting posts by ID
├── posts.json       # JSON data store containing blog entries
├── style.css        # Global styles and layout formatting
├── .gitignore       # Git ignore rules
└── README.md        # Project documentation
```

---

## Quick Start (Local Setup)

### Prerequisites

Ensure you have **PHP (>= 7.4 or 8.x)** and **Git** installed on your system.

### 1. Clone this repository

```bash
git clone https://github.com/santisazalema/php-mini-blog.git
cd php-mini-blog
```

### 2. Start PHP's built-in development server

Run the following command inside the project root directory:

```bash
php -S localhost:8000
```

### 3. Open in your browser

Visit `http://localhost:8000` to view, create, and delete posts.

---

## Author

**Santiago Isaza Lema**

- GitHub: [@santisazalema](https://github.com/santisazalema)
- LinkedIn: [santiagoisazalema](https://www.linkedin.com/in/santiagoisazalema)
- Email: santisazalema@gmail.com

---

## License

This project is open-source and available under the MIT License.
