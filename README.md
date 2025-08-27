# Blog CRUD API (PHP + MySQL)

This is a simple, modular RESTful API for managing blog posts built with  PHP and PDO.

## Project structure
```
blog-crud/
  config/
    .env         # environment variables (already provided)
    env.php      # loads env into constants
  public/
    index.php    # entry point (point your webserver here)
    .htaccess
  routes/
    posts.php    # route handlers
  controllers/
    PostController.php
  services/
    PostService.php
  helpers/
    db.php
    response.php
  database/
    blog.sql     # create database + posts table
  postman/
    blog-crud.postman_collection.json
  README.md
```

## Setup (XAMPP / Apache)
1. Extract the zip into `C:\xampp\htdocs\` so path is `C:\xampp\htdocs\blog-crud\`.
2. Import SQL: open phpMyAdmin → Import → choose `database/blog.sql`, or run in MySQL CLI:
   ```sql
   SOURCE path/to/blog.sql;
   ```
3. Ensure `config/.env` has correct DB settings (defaults are for local XAMPP):
   ```ini
   DB_HOST=localhost
   DB_NAME=blog_db
   DB_USER=root
   DB_PASS=
   APP_URL=http://localhost/blog-crud/public
   ```
4. Access in browser or Postman:
   ```
   http://localhost/blog-crud/public/posts
   ```

## Setup (PHP built-in server)
From project root run:
```bash
php -S localhost:8000 -t public
```
Then use `http://localhost:8000/posts` in Postman.

## API Endpoints
- `POST /posts` - create post (body: `title`, `content`, `author`)
- `GET /posts` - list posts (`?page=1&per=10`)
- `GET /posts/{id}` - get post by id
- `PUT /posts/{id}` - update post (body: `title`, `content`, `author`)
- `DELETE /posts/{id}` - delete post

## Postman
Import `postman/blog-crud.postman_collection.json` and set `base_url` to `http://localhost/blog-crud/public` (or `http://localhost:8000` if using built-in server).

## Notes
- Uses prepared statements (PDO) to prevent SQL injection.
- Returns JSON responses and proper HTTP status codes.
- You can enable JWT auth on protected routes by integrating the `JWT_SECRET` from `.env` and adding middleware in `routes/posts.php`.
