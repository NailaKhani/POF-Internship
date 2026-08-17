<?php

// ============================================================
// DAY 3 PRACTICAL: PHP OOP - Building Simple PHP Classes
// Intern: Naila | POFIT | POF Internship 2026
// ============================================================


// -----------------------------------------------
// TASK 1: A Simple Class with Constructor & Methods
// -----------------------------------------------
class Department {
    public string $name;
    public string $head;
    private int $staffCount;

    public function __construct(string $name, string $head, int $staffCount) {
        $this->name = $name;
        $this->head = $head;
        $this->staffCount = $staffCount;
    }

    public function getInfo(): string {
        return "Department: {$this->name} | Head: {$this->head} | Staff: {$this->staffCount}";
    }

    // Private method - only accessible inside the class
    private function isLargeDepartment(): bool {
        return $this->staffCount > 50;
    }

    public function getDepartmentSize(): string {
        return $this->isLargeDepartment() ? "Large Department" : "Small Department";
    }
}

$itDept = new Department("POFIT", "Mr. Babar", 30);
echo $itDept->getInfo() . "<br>";
echo $itDept->getDepartmentSize() . "<br><br>";


// -----------------------------------------------
// TASK 2: Inheritance
// -----------------------------------------------
class Person {
    public string $name;
    public int $age;

    public function __construct(string $name, int $age) {
        $this->name = $name;
        $this->age = $age;
    }

    public function describe(): string {
        return "Name: {$this->name}, Age: {$this->age}";
    }
}

class Intern extends Person {
    public string $department;
    public int $weeks;

    public function __construct(string $name, int $age, string $department, int $weeks) {
        parent::__construct($name, $age);
        $this->department = $department;
        $this->weeks = $weeks;
    }

    // Override parent method
    public function describe(): string {
        return parent::describe() . " | Intern at: {$this->department} for {$this->weeks} weeks.";
    }
}

$naila = new Intern("Naila", 22, "POFIT", 6);
echo $naila->describe() . "<br><br>";


// -----------------------------------------------
// TASK 3: Traits
// -----------------------------------------------
trait Timestampable {
    public function getCreatedAt(): string {
        return "Record created at: " . date("d-M-Y H:i:s");
    }
}

trait Auditable {
    public function getAuditLog(string $action): string {
        return "[AUDIT] Action '{$action}' performed by {$this->name}";
    }
}

class Staff {
    use Timestampable, Auditable;

    public string $name;
    public string $role;

    public function __construct(string $name, string $role) {
        $this->name = $name;
        $this->role = $role;
    }
}

$staffMember = new Staff("Naila", "Software Intern");
echo $staffMember->getCreatedAt() . "<br>";
echo $staffMember->getAuditLog("Submitted daily report") . "<br>";
