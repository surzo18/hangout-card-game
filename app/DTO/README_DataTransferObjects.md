# DataTransferObjects

This directory contains all **Data Transfer Objects (DTOs)** used for structuring and safely passing data within the application — particularly between layers like controllers, services, and repositories.

---

## Purpose

DTOs help you:

- Encapsulate request or response data in a structured format
- Separate application logic from raw input data (e.g., `Request` objects)
- Promote immutability and type safety
- Prevent leaking domain entities into external layers (API, jobs, etc.)

---

## Base Class: `BaseDTO`

All DTOs in this directory extend the abstract `BaseDTO` class:

```php
abstract class BaseDTO implements ArrayableDTO
```

### Key Features

- ✅ `fromArray(array $data)`  
  Static factory method to instantiate DTOs from associative arrays.

- ✅ `toJson(int $flags)`  
  Converts the DTO to a JSON string, using flags like `JSON_PRETTY_PRINT`.

- ✅ Implements `ArrayableDTO`  
  Interface to enforce implementation of `toArray()`.

Example usage:

```php
$userDto = UserDTO::fromArray([
    'name' => 'Alice',
    'email' => 'alice@example.com'
]);

echo $userDto->toJson();
```

---

## Example Structure

```
app/
└── DataTransferObjects/
    ├── BaseDTO.php
    ├── UserDTO.php
    └── OrderDTO.php
```

Each DTO should:

- Extend `BaseDTO`
- Define a constructor with typed public properties (via promoted properties)
- Implement the `toArray()` method explicitly or implicitly (if using reflection)

---

## Best Practices

- Keep DTOs immutable – avoid setters or mutable public properties.
- Use them for both incoming (e.g. from `Request`) and outgoing (e.g. for responses) data.
- If your DTO becomes too complex, consider splitting it into smaller DTOs or using nested DTOs.

---

> DTOs are especially useful when decoupling your application logic from framework-specific concerns like HTTP requests or database models.
