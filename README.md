# PHP MVC Framework

A small MVC framework written from scratch in PHP 8.3, with a Contact Book CRUD
application built on top of it.

## Requirements

- PHP 8.3 or higher
- Composer
- SQLite (default, no install needed) or MySQL 8

## Setup

Clone the repo, then from the project folder:

    composer install

Now pick how you want to serve it. Two options.

### Option A: PHP built-in server (zero config)

Make sure no other service is using the port you pick (Apache, etc.). Then:

    php -S 127.0.0.1:8000 -t public public/index.php

Open http://127.0.0.1:8000 in your browser.

If you get `Failed to listen on 127.0.0.1:8000 (reason: ... forbidden by its
access permissions)`, the port is taken — usually by Apache. Either stop
Apache, or use a different port:

    php -S 127.0.0.1:9000 -t public public/index.php

### Option B: Apache (XAMPP)

Add a vhost to `C:\xampp\apache\conf\extra\httpd-vhosts.conf`:

    <VirtualHost *:8000>
        ServerName localhost
        DocumentRoot "D:/www/PHP MVC Framework/public"
        <Directory "D:/www/PHP MVC Framework/public">
            AllowOverride All
            Require all granted
        </Directory>
    </VirtualHost>

Make sure `httpd.conf` has `Listen 8000`, `mod_rewrite` enabled, and
`Include conf/extra/httpd-vhosts.conf` uncommented. Restart Apache, then open
http://localhost:8000.

### Database

On the first request the database file and schema are created automatically,
and 5 sample contacts are seeded so the screens are not empty. No manual
migrate step needed.

If you would rather migrate explicitly (for example before deploying or to
confirm the schema applied), you can still run:

    php database/migrate.php

To use MySQL instead of SQLite, edit `config/database.php`, set `'default'` to
`'mysql'`, fill in the credentials, then either run the migrate script or just
load the site. Auto-migrate works on both drivers.

## Folder layout

    app/                application code (the MVP)
      Controllers/      HomeController, ContactController
      Models/           Contact (extends Core\Database\Model)
      Repositories/     ContactRepositoryInterface
      Views/            home, layouts, contacts/*
      Middleware/       reserved for future request middleware
    core/               the framework itself
      Http/             Request, Response, Router, Route, Dispatcher, HttpMethod
      Database/         Connection, QueryBuilder, Migrator, Model, Findable, Persistable
        Drivers/        MySQLDriver, SQLiteDriver
      View/             Engine.php
      Container/        Container.php
      Validation/       Validator.php
      Application.php
    config/             app.php, database.php, bindings.php
    public/             index.php (the only entry point), .htaccess
    routes/             web.php
    database/           schema.php (table + seed data), migrate.php (CLI), .sqlite at runtime
    docs/               SOLID.md

## Routes

    GET    /                       dashboard
    GET    /contacts               list contacts (supports ?q= for search)
    GET    /contacts/create        new contact form
    POST   /contacts               create a contact
    GET    /contacts/{id}          show one contact
    GET    /contacts/{id}/edit     edit contact form
    PUT    /contacts/{id}          update a contact
    DELETE /contacts/{id}          delete a contact

HTML forms can only send GET or POST, so PUT and DELETE are spoofed using a
hidden `_method` field that `HttpMethod::fromRequest()` picks up.

## The MVP — Contact Book

A simple address book. The `contacts` table holds name, email, phone, company,
notes, and timestamps. The list view supports a `?q=` search that matches
across name, email, phone, and company. The dashboard at `/` shows totals
(how many contacts overall, how many have email / phone / company).

Validation rules used:

- `name`: required, 2 to 120 characters
- `email`: optional, must be a valid email if provided, 160 chars max

## Design notes

The router (`core/Http/Router.php`) only matches a request to a route. It does
not dispatch and does not render. The Dispatcher (`core/Http/Dispatcher.php`)
takes a matched route, resolves the controller from the container, and invokes
the action with autowired dependencies and route parameters.

The container (`core/Container/Container.php`) does reflection-based
autowiring. Anything a controller declares in its constructor that is a class
or interface is resolved automatically.

The database layer uses a driver interface (`core/Database/DatabaseDriver.php`)
so `Connection` never depends on PDO construction details directly.
`MySQLDriver` and `SQLiteDriver` are interchangeable.

The `Migrator` (`core/Database/Migrator.php`) reads `database/schema.php` and
either creates the schema if it is missing (`ensureMigrated`, called on every
boot) or runs it freshly with seed data (`runFresh`, called by the CLI script).
Auto-migrate runs once on the first request and is a no-op afterwards.

The Model base class implements two small interfaces, `Findable` and
`Persistable`, instead of one fat one. A read-only repository can implement
only `Findable`.

Controllers depend on `ContactRepositoryInterface`, not on the concrete
`Contact` class. The interface-to-class binding lives in `config/bindings.php`.

PHP 8.3 features used: readonly properties on `Request`, constructor property
promotion across all classes, an enum for `HttpMethod`, `match` expressions in
the validator and driver factory, union types on ID parameters, and named
arguments at boot.

## Validation

The validator takes a flat array of rules, pipe-separated:

    'name' => 'required|min:2|max:120'

Rules supported: `required`, `min:N`, `max:N`, `email`. On failure the
controller re-renders the form with the old values and per-field error
messages, and returns HTTP 422.

## See also

`docs/SOLID.md` for the SOLID design justification with class and method
references.
