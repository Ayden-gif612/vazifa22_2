<?php

require_once 'Employee.php';

class Manager extends Employee {
    public $department;

    function __construct($name, $salary, $department) {
        parent::__construct($name, $salary);
        $this->department = $department;
    }

    function manage() {
        echo $this->name . " boshqaryapti. Bo'lim: " . $this->department . "<br>";
    }
}
