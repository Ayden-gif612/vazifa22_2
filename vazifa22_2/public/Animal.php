<?php

class Animal {
    public $name;
    public $color;

    function __construct($name, $color) {
        $this->name = $name;
        $this->color = $color;
    }

    function eat() {
        echo $this->name . " ovqatlanmoqda. Rangi: " . $this->color . "<br>";
    }
}
