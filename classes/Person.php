<?php

class Person {
    public $name;
    private $age;

    public function __construct($name, $age) {
        $this->name = $name;
        $this->age = $age;
    }

    public function getAge() {
        return $this->age;
    }

    public function greet() {
        return "Hello, I am " . $this->name;
    }

    public static function staticMethod() {
        return "Static method called";
    }

    public function __toString() {
        return "Person: " . $this->name;
    }
}
