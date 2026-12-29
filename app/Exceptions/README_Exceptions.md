# Exceptions

This directory contains all **custom exception classes** and the global exception handler used by the application.

---

## Purpose

The `Exceptions/` directory is responsible for:

- Defining domain-specific or application-specific exceptions
- Centralizing exception handling logic
- Customizing HTTP and validation error responses
- Logging and reporting errors in a structured way

---

## Handler.php

The `Handler` class extends Laravel’s default `ExceptionHandler` and serves as the **central place for error handling**.

### Key Features

- ✅ `dontReport`  
  Array of exception types that should not be reported (e.g. for user mistakes).

- ✅ `dontFlash`  
  Sensitive input fields that should never be flashed to the session on validation errors.

- ✅ `register()`  
  This method is used to register custom reporting or rendering logic for exceptions.

Example:

```php
$this->renderable(function (CustomException $e, Request $request) {
    return response()->json(['message' => 'A custom error occurred'], 400);
});
```

---

## Creating Custom Exceptions

Create a new exception using Artisan:

```bash
php artisan make:exception InvalidCouponException
```

This will generate a file like:

```php
class InvalidCouponException extends \Exception
{
    //
}
```

You can override methods like `render()` or `report()` if needed.

---

## Suggested Structure

```
app/
└── Exceptions/
    ├── Handler.php
    ├── InvalidCouponException.php
    └── PaymentFailedException.php
```

---

## Best Practices

- Group exception classes by domain if needed (e.g. `Order/`, `Auth/`)
- Use exceptions to **control flow** in services or actions (e.g. early exits)
- Avoid catching exceptions where Laravel’s automatic handling is sufficient
- Log exceptions only when needed – Laravel handles most logging already

---

> For more information, see the [Laravel Exception Handling Documentation](https://laravel.com/docs/errors#exception-handling).
