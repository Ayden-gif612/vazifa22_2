<?php

class Vehicle {
    public $brand;
    public $speed;

    function __construct($brand, $speed) {
        $this->brand = $brand;
        $this->speed = $speed;
    }

    function move() {
        echo $this->brand . " harakatlanmoqda. Tezlik: " . $this->speed . "<br>";
    }
}
