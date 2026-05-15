# PHP MVC Framework

A small MVC framework written from scratch in PHP 8.3

## Requirements

- PHP 8.3 or higher
- Composer
- SQLite (default) or MySQL 8

## Folder layout

    app/              application code (the MVP)
      Controllers/
      Models/
      Repositories/
      Views/
      Middleware/
    core/             the framework itself
      Http/           Request, Response, Router, Route, Dispatcher, HttpMethod
      Database/       Connection, QueryBuilder, Model, Findable, Persistable
        Drivers/      MySQLDriver, SQLiteDriver
      View/           Engine.php
      Container/      Container.php
      Validation/     Validator.php
      Application.php
    config/           app.php, database.php, bindings.php
    public/           index.php (the only entry point), .htaccess
    routes/           web.php
    database/         migrate.php (and the sqlite file at runtime)
    docs/             SOLID.md

## Routes

    GET    /                       home page
    GET    /posts                  list posts
    GET    /posts/create           new post form
    POST   /posts                  create a post
    GET    /posts/{id}             show one post
    GET    /posts/{id}/edit        edit post form
    PUT    /posts/{id}             update a post
    DELETE /posts/{id}             delete a post
