# SOLID Design Justification

This document maps each SOLID principle to specific classes and methods in this framework.

---

## S — Single Responsibility

Each class has exactly one reason to change.

| Class | Sole responsibility |
| --- | --- |
| `Core\Http\Request` | Wraps HTTP input and route parameters. No routing, no database access, no rendering. |
| `Core\Http\Response` | Builds and emits an HTTP response. No business logic. |
| `Core\Http\Router::resolve()` | Matches a `Request` to a `Route` + parameters. Does not dispatch or render. |
| `Core\Http\Dispatcher::dispatch()` | Resolves the controller from the container and invokes its action. Does not match routes. |
| `Core\View\Engine::render()` | Turns `(template + data)` into HTML. Does not load configuration or hit the DB. |
| `Core\Database\Connection` | Owns the PDO handle and executes prepared statements. Does not build SQL strings. |
| `Core\Database\QueryBuilder` | Assembles parameterized SQL. Does not open connections. |
| `Core\Validation\Validator::validate()` | Applies rules to a data array. Does not render messages. |

**Counter-example avoided:** the spec warns against a `Router::handle()` that routes *and* dispatches *and* renders. We split that into `Router` + `Dispatcher` + `Response`.

---

## O — Open / Closed

Behaviour is extended by adding new classes, not by modifying existing ones.

- **`Core\Database\DatabaseDriver` interface** is the extension seam for persistence.
  - `MySQLDriver` (`core/Database/Drivers/MySQLDriver.php`) and `SQLiteDriver` (`core/Database/Drivers/SQLiteDriver.php`) both implement it.
  - Adding another driver requires creating one new driver class and registering it in `Application::registerCoreBindings()`; `Connection.php` is never touched.
- **`ContactRepositoryInterface`** is the extension seam for contact storage. A `CachedContactRepository` (decorator) or `FileContactRepository` can be added without changing `ContactController`.
- **Driver selection** is handled with a PHP `match` expression in `Application::registerCoreBindings()`. New supported driver names are added there while `Connection` stays closed to modification.

---

## L — Liskov Substitution

Implementations of the same interface are fully interchangeable.

- `MySQLDriver::connect(array $config): PDO` and `SQLiteDriver::connect(array $config): PDO` share identical signatures and both return a configured `PDO` with `ERRMODE_EXCEPTION` enabled. Either may be injected into `Connection` with no behavioural surprises.
- `Core\Database\Model` implements both `Findable` and `Persistable` and respects their contracts. Any subclass (`App\Models\Contact`) is a valid `ContactRepositoryInterface` wherever one is required (see `ContactController::__construct`).
- No implementation strengthens preconditions or weakens postconditions: every driver returns a real PDO, every model method returns the type declared on the interface.

---

## I — Interface Segregation

Clients depend only on the methods they use.

- `Core\Database\Findable` exposes `all()` and `find()`.
- `Core\Database\Persistable` exposes `create()`, `update()`, `delete()`.
- A read-only repository (e.g. a `RecentContactsView` for a dashboard widget) implements **only `Findable`** and is never forced to stub `save()` / `delete()`.
- `ContactRepositoryInterface` *composes* both small interfaces (`extends Findable, Persistable`) rather than declaring a fat single interface — this lets future read-only consumers depend on the narrowest possible type.

---

## D — Dependency Inversion

High-level modules depend on abstractions, not concretions. Concretes are wired at runtime by the DI container.

- **`ContactController::__construct(ContactRepositoryInterface $contacts, Engine $view, Validator $validator)`** — the controller never names `App\Models\Contact` or any concrete repository class.
- **`Connection::__construct(DatabaseDriver $driver, array $config)`** — `Connection` depends on the interface, never on `MySQLDriver` or PDO construction details.
- **Container bindings (`config/bindings.php`)** map `ContactRepositoryInterface::class => Contact::class`. Replacing the implementation is a one-line change.
- **`Core\Application::registerCoreBindings()`** uses a `match` over the configured driver name to bind the right `DatabaseDriver` implementation. The application's `Connection` consumer is untouched by that choice.
- **`Core\Container\Container::build()`** autowires constructor arguments via `ReflectionClass`, so every collaborator can be resolved without manual `new` calls in user code.

---

## Summary table

| Principle | Primary evidence |
| --- | --- |
| S | `Router` vs `Dispatcher` vs `Response`; `Connection` vs `QueryBuilder` |
| O | `DatabaseDriver` interface + Drivers; driver selection `match` |
| L | Drivers + `Model` honour their interface contracts |
| I | `Findable` / `Persistable` split, composed by `ContactRepositoryInterface` |
| D | `ContactController` ← `ContactRepositoryInterface`; `Connection` ← `DatabaseDriver`; bindings in `config/bindings.php` |
