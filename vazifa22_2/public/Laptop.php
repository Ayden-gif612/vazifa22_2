<?php

require_once 'Device.php';

class Laptop extends Device {
    public $ram;
    public $storage;

    function __construct($brand, $price, $ram, $storage) {
        parent::__construct($brand, $price);
        $this->ram = $ram;
        $this->storage = $storage;
    }

    function getSpecs() {
        echo "Brand: " . $this->brand . ", narx: " . $this->price . ", RAM: " . $this->ram . "GB, xotira: " . $this->storage . "GB<br>";
    }
}
