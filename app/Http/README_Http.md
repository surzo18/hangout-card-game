# Http

This directory contains all HTTP-specific layers of the application. It acts as the entry point for web requests and handles request validation, routing, middleware processing, and controller actions.

---

## Structure Overview

```
app/
└── Http/
    ├── Controllers/
    ├── Middleware/
    ├── Requests/
    └── Kernel.php
```

---

## 📁 Controllers/

Holds all **controller classes**, which serve as the main point for handling HTTP requests and returning responses.

- Each controller method maps to a specific route.
- Follows the **Controller-Service-Repository** pattern (if applicable).
- Example: `UserController`, `OrderController`, `AuthController`.

---

## 📁 Middleware/

Middleware are filters that process HTTP requests before they reach the controller or after the response is generated.

- Common examples: Authentication, CORS, Localization, Logging.
- Registered in `Kernel.php` under `$middleware`, `$middlewareGroups`, or `$routeMiddleware`.

---

## 📁 Requests/

Contains **Form Request** classes, used for:

- Validating incoming request data
- Authorizing the request
- Providing clean DTO-style access to validated input

Generated via:

```bash
php artisan make:request StoreOrderRequest
```

---

## 📄 Kernel.php

Acts as the central registry for HTTP middleware.

- Registers global, route, and group middleware
- Defines the application’s HTTP request lifecycle

Example:

```php
protected $middlewareGroups = [
    'web' => [
        \App\Http\Middleware\EncryptCookies::class,
        // ...
    ],
];
```

---

## Best Practices

- Keep controllers thin – offload logic to **services** or **actions**
- Group related controllers into subfolders if needed (e.g., `Admin/`, `API/`)
- Use **Form Requests** for validation, not inline controller logic
- Avoid business logic in middleware – keep it focused on cross-cutting concerns

---

> For more details, refer to the [Laravel HTTP Layer Documentation](https://laravel.com/docs/controllers).
