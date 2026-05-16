<?php

require_once 'Vehicle.php';

class Car extends Vehicle {
    public $fuelType;

    function __construct($brand, $speed, $fuelType) {
        parent::__construct($brand, $speed);
        $this->fuelType = $fuelType;
    }

    function showCarInfo() {
        echo "Mashina: " . $this->brand . ", tezlik: " . $this->speed . ", yoqilgi: " . $this->fuelType . "<br>";
    }
}
