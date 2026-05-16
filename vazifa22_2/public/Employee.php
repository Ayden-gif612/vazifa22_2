<?php

class Employee {
    public $name;
    public $salary;

    function __construct($name, $salary) {
        $this->name = $name;
        $this->salary = $salary;
    }

    function work() {
        echo $this->name . " ishlayapti. Maosh: " . $this->salary . "<br>";
    }
}
