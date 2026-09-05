Markdown
# PHP Mini Blog 📝

A lightweight, flat-file blog web application built with vanilla **PHP**, **HTML5**, and **CSS3**. It uses a structured JSON file (`posts.json`) for data persistence, allowing you to create and view blog posts without needing a traditional database engine like MySQL.

---

## 🚀 Features

- **No Database Required:** Stores all blog data in a lightweight, flat-file `posts.json`.
- **Full Post Management:** Create, save, view, and read individual blog posts.
- **Clean & Responsive UI:** Minimalist and readable styling powered by vanilla CSS3.
- **Lightweight Architecture:** Zero heavy frameworks or external dependencies.
- **Instant Local Deployment:** Runs out of the box with PHP's built-in development server.

---

## 🛠️ Tech Stack

- **Backend:** PHP (Native)
- **Data Storage:** JSON (`posts.json`)
- **Frontend:** HTML5, CSS3 (`style.css`)
- **Version Control & Hosting:** Git, GitHub

---

## 📂 Project Structure

```text
php-mini-blog/
├── index.php        # Main entry point: displays the list of published posts
├── post.php         # Single post view: displays the full content of an article
├── new_post.php     # Form page for creating and submitting a new post
├── save_post.php    # Server-side logic for parsing and appending posts to posts.json
├── posts.json       # JSON data store containing all blog entries
├── style.css        # Global styles and layout formatting
└── README.md        # Project documentation
⚙️ Quick Start (Local Setup)
Prerequisites
Ensure you have PHP (>= 7.4 or 8.x) and Git installed on your system.

1. Clone this repository
Bash
git clone [https://github.com/santisazalema/php-mini-blog.git](https://github.com/santisazalema/php-mini-blog.git)
cd php-mini-blog
2. Start PHP's built-in development server
Run the following command inside the project root directory:

Bash
php -S localhost:8000
3. Open in your browser
Visit http://localhost:8000 to view and test the application.

👨‍💻 Author
Santiago Isaza Lema

GitHub: @santisazalema

LinkedIn: santiagoisazalema

Email: santisazalema@gmail.com

📄 License
This project is open-source and available under the MIT License.
