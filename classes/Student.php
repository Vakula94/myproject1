<?php
require_once "Person.php";

class Student extends Person {

    public function __construct($name, $age) {
        parent::__construct($name, $age);
    }

    public function study() {
        return $this->name . " is studying.";
    }
}
