# PHP 8 Throwable Hierarchy

This document outlines the built-in exception and error hierarchy in PHP 8.

## Overview

All exceptions and errors in PHP implement the `Throwable` interface.

```
Throwable
├── Exception
└── Error
```

---

## Exception Branch

Base class for all userland and many SPL exceptions.

```
Exception
├── LogicException
│   ├── BadFunctionCallException
│   │   └── BadMethodCallException
│   ├── DomainException
│   ├── InvalidArgumentException
│   ├── LengthException
│   └── OutOfRangeException
│
└── RuntimeException
    ├── OutOfBoundsException
    ├── OverflowException
    ├── RangeException
    ├── UnderflowException
    └── UnexpectedValueException
```

---

## Error Branch

Represents internal PHP errors (introduced in PHP 7+).

```
Error
├── ArithmeticError
│   └── DivisionByZeroError
│
├── AssertionError
│
├── CompileError
│   └── ParseError
│
├── TypeError
│   └── ArgumentCountError
│
├── ValueError
│
└── UnhandledMatchError
```

---

## Notes

* All classes implement the `Throwable` interface.
* Both `Exception` and `Error` can be caught using:

  ```php
  catch (Throwable $e) { }
  ```
* All built-in exceptions and errors:

  * Default `$code` = `0`
  * No predefined numeric error codes
* Developers can extend `Exception` to create custom exceptions.

---

## Example

```php
try {
    throw new InvalidArgumentException("Invalid input");
} catch (Throwable $e) {
    echo get_class($e);
}
```

---

## PHP Version

This hierarchy reflects **PHP 8.x** (including 8.0–8.3).
