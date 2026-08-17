# Day 3: PHP Object-Oriented Programming (OOP)

**Date:** 13-Aug-2026
**Topic:** Classes, Objects, Inheritance, Traits, Namespaces

---

## 1. What is OOP?
Object-Oriented Programming (OOP) is a programming paradigm that organizes code around **Objects** rather than functions and logic. It makes code more reusable, maintainable, and scalable.

The 4 main pillars of OOP:
- **Encapsulation** - Bundling data and methods together inside a class.
- **Inheritance** - A class can inherit properties and methods from another class.
- **Polymorphism** - One interface, multiple implementations.
- **Abstraction** - Hiding complex implementation, showing only what is necessary.

---

## 2. Classes and Objects

A **Class** is a blueprint/template. An **Object** is an instance (real thing) created from that blueprint.

- *Real-life analogy:* A "Car" is a class (blueprint). Your specific car (e.g., Toyota Corolla, Red Color) is an object (instance) of that class.

```php
<?php
// Defining a Class
class Intern {
    // Properties (variables inside a class)
    public string $name;
    public string $department;

    // Constructor (called automatically when object is created)
    public function __construct(string $name, string $department) {
        $this->name = $name;
        $this->department = $department;
    }

    // Method (function inside a class)
    public function introduce(): string {
        return "Hi, I am {$this->name} from {$this->department} department.";
    }
}

// Creating an Object (Instance) of the class
$intern1 = new Intern("Naila", "POFIT");
echo $intern1->introduce();
// Output: Hi, I am Naila from POFIT department.
?>
```

---

## 3. Access Modifiers
Control who can access a property or method.

| Modifier | Description |
|----------|-------------|
| `public` | Accessible from anywhere (inside and outside the class) |
| `protected` | Accessible only within the class and its child classes |
| `private` | Accessible only within the class itself |

---

## 4. Inheritance
A child class can **inherit** all properties and methods from a parent class, and can also add its own.

```php
<?php
// Parent Class
class Employee {
    public string $name;
    public string $company;

    public function __construct(string $name, string $company) {
        $this->name = $name;
        $this->company = $company;
    }

    public function getDetails(): string {
        return "{$this->name} works at {$this->company}.";
    }
}

// Child Class (inherits from Employee)
class Intern extends Employee {
    public int $durationWeeks;

    public function __construct(string $name, string $company, int $durationWeeks) {
        parent::__construct($name, $company); // Call parent constructor
        $this->durationWeeks = $durationWeeks;
    }

    // Overriding the parent method (Polymorphism)
    public function getDetails(): string {
        return "{$this->name} is a {$this->durationWeeks}-week intern at {$this->company}.";
    }
}

$emp = new Employee("Mr. Babar", "POF");
$intern = new Intern("Naila", "POF", 6);

echo $emp->getDetails();    // Mr. Ahmad works at POF.
echo $intern->getDetails(); // Naila is a 6-week intern at POF.
?>
```

---

## 5. Traits
A **Trait** solves the problem that PHP does not support multiple inheritance (a class cannot extend more than one parent). Traits are reusable blocks of methods that can be "mixed in" to any class.

```php
<?php
trait Greetable {
    public function greet(): string {
        return "Hello! I am {$this->name}.";
    }
}

trait Loggable {
    public function log(string $action): string {
        return "[LOG] {$this->name} performed: {$action}";
    }
}

class Staff {
    use Greetable, Loggable; // Using multiple traits

    public string $name;

    public function __construct(string $name) {
        $this->name = $name;
    }
}

$staff = new Staff("Naila");
echo $staff->greet();              // Hello! I am Naila.
echo $staff->log("Updated record"); // [LOG] Naila performed: Updated record
?>
```

---

## 6. Namespaces
Namespaces are used to **organize your classes** into groups and avoid naming conflicts (e.g., two classes with the same name in different parts of the project). Laravel uses Namespaces extensively.

```php
<?php
namespace App\Models; // This class belongs to the App\Models namespace

class User {
    public string $name;

    public function __construct(string $name) {
        $this->name = $name;
    }
}
?>
```
To use this class elsewhere:
```php
<?php
use App\Models\User;

$user = new User("Naila");
?>
```

---

**Practical Task:** Build simple PHP classes using all OOP concepts above.

## Output Screenshot

![Day 3 Output](screenshots/day3_output.png)
