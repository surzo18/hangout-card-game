# Controllers

This directory contains all **HTTP controllers** that handle incoming requests and return responses. Controllers act as intermediaries between the application's routes and its business logic (typically implemented in Services or Actions).

---

## Purpose

- Handle HTTP request logic
- Delegate core logic to services, actions, or use cases
- Return appropriate HTTP responses (JSON, views, redirects, etc.)
- Organize functionality into RESTful or resource-oriented classes

---

## Structure

Your controllers are organized into meaningful subdirectories:

```
Http/
└── Controllers/
    ├── Admin/           # Controllers for admin panel logic
    ├── Api/             # API-only controllers (returning JSON)
    ├── Auth/            # Authentication-related controllers
    ├── Controller.php   # Base controller class (optional)
    ├── HomeController.php
    ├── LanguageController.php
    ├── NewsletterController.php
    ├── OrderController.php
    └── RulebookController.php
```

---

## Example Patterns

### 1. Thin Controllers, Fat Services

Controllers should delegate business logic:

```php
public function store(StoreOrderRequest $request)
{
    $order = $this->orderService->create($request->validated());
    return response()->json($order);
}
```

### 2. Subfolder Usage

- `Admin/` – for back-office functionality
- `Api/` – for stateless endpoints
- `Auth/` – for login, register, password reset, etc.

---

## Best Practices

- Keep controllers minimal and readable
- Never perform validation, database queries, and business logic all in the controller
- Prefer **FormRequest** classes for validation
- Return clear and consistent responses (especially in `Api/` controllers)
- Use meaningful route names and method signatures (e.g., `index()`, `store()`, `update()`)

---

> See the [Laravel Controllers Documentation](https://laravel.com/docs/controllers) for more details.
