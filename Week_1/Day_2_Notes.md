# Day 2: PHP Basics (Variables, Operators, Loops, Arrays, Functions)

**Date:** 12-Aug-2026
**Topic:** Core PHP Fundamentals

---

## 1. What is PHP?
PHP (Hypertext Preprocessor) is a server-side scripting language used to create dynamic web pages. All PHP code must be enclosed within `<?php` and `?>` tags.

## 2. Variables & Data Types
Variables are used to store data. In PHP, a variable starts with the `$` sign, followed by the name of the variable.
- PHP is a loosely typed language (you don't have to declare data types like `int` or `string` explicitly).
```php
<?php
$name = "Naila"; // String
$age = 22;       // Integer
$price = 10.5;   // Float
$isIntern = true;// Boolean
?>
```

## 3. Operators
Operators are used to perform operations on variables and values.
- **Arithmetic:** `+`, `-`, `*`, `/`, `%` (Modulus)
- **Assignment:** `=`, `+=`, `-=`
- **Comparison:** `==` (Equal), `===` (Identical/Strict), `!=` (Not Equal), `>`, `<`
- **Logical:** `&&` (And), `||` (Or), `!` (Not)

## 4. Conditional Statements
Used to perform different actions based on different conditions.
```php
<?php
$time = 10;
if ($time < 12) {
    echo "Good morning!";
} elseif ($time < 18) {
    echo "Good afternoon!";
} else {
    echo "Good evening!";
}
?>
```

## 5. Loops
Loops are used to execute the same block of code again and again, as long as a certain condition is true.
- **while:** loops through a block of code as long as the specified condition is true.
- **for:** loops through a block of code a specified number of times.
- **foreach:** loops through a block of code for each element in an array.

```php
<?php
// For Loop Example
for ($i = 1; $i <= 5; $i++) {
    echo "Number: $i <br>";
}
?>
```

## 6. Arrays
An array stores multiple values in one single variable.
- **Indexed Array:** Arrays with a numeric index.
- **Associative Array:** Arrays with named keys.

```php
<?php
// Indexed Array
$colors = array("Red", "Green", "Blue");

// Associative Array (Very common in Laravel/Databases)
$intern = [
    "name" => "Naila",
    "role" => "Software Developer",
    "company" => "POF"
];
echo $intern["name"]; // Outputs: Naila
?>
```

## 7. Functions
A function is a block of statements that can be used repeatedly in a program.
```php
<?php
function greetUser($name) {
    return "Hello, " . $name . "! Welcome to POFIT.";
}

echo greetUser("Naila");
?>
```

---
**Practical Task:** Write basic PHP logic using all the concepts above.


## Output Screenshot

![Day 2 Output](screenshots/day2_output.png)
