<?php

class Person {
    public $name;
    public $age;

    function __construct($name, $age) {
        $this->name = $name;
        $this->age = $age;
    }

    function getInfo() {
        echo "Ism: " . $this->name . ", yosh: " . $this->age . "<br>";
    }
}
