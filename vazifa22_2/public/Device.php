<?php

class Device {
    public $brand;
    public $price;

    function __construct($brand, $price) {
        $this->brand = $brand;
        $this->price = $price;
    }

    function turnOn() {
        echo $this->brand . " yoqildi. Narxi: " . $this->price . "<br>";
    }
}
