# ModThree FSM

A simple **Finite State Machine (FSM)** implementation in PHP to calculate **modulo 3** of a binary number.

---

## Project Structure

```FSM/
├── src/
│ ├── FiniteStateMachine.php # Generic FSM implementation
│ └── ModThree.php # ModThree calculator using FSM
├── tests/
│ └── ModThreeTest.php # PHPUnit tests for ModThree
├── index.php # Demo script
├── composer.json
├── composer.lock
├── phpunit.phar
├── phpunit.xml # PHPUnit configuration
└── vendor/ # Composer dependencies

```

---

## Requirements

- PHP 8.0 or higher
- Composer
- PHPUnit (included as `phpunit.phar` or install via Composer)

---

## Installation
- Clone the repository locally:
```
git clone https://github.com/a-vesra/fsm.git
```

- Install dependencies via Composer:
```
composer install
```
- Run the demo:

```
php index.php
```
---

### Running Tests
To run all tests:

```
php phpunit.phar --configuration phpunit.xml
```

or if installed globally:
```
vendor/bin/phpunit --configuration phpunit.xml
```
---
### Features
- Generic Finite State Machine implementation (FiniteStateMachine.php)
- Modulo 3 calculator using FSM (ModThree.php)
- Unit tests for normal, edge, and invalid cases (ModThreeTest.php)
- Handles binary strings of arbitrary length
- Validates input strictly (0 or 1 only)
---
### Notes for Reviewer
- `index.php` contains a demo for single or multiple binary inputs and also prints the corresponding decimal values.
- All invalid inputs (e.g., negative signs, letters, decimals, empty strings) are also tested in `tests/ModThreeTest.php`.
- The FSM implementation is generic and can be reused for other input alphabets or state machines.