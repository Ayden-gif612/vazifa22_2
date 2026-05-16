<?php

require_once 'Student.php';
require_once 'Car.php';
require_once 'Manager.php';
require_once 'Cat.php';
require_once 'Laptop.php';

echo "1 - Person va Student<br>";
$s1 = new Student("Ali", 17, "10-A");
$s1->getInfo();
$s1->study();

echo "<br>2 - Vehicle va Car<br>";
$c1 = new Car("Toyota", 120, "benzin");
$c1->move();
$c1->showCarInfo();

echo "<br>3 - Employee va Manager<br>";
$m1 = new Manager("Vali", 5000000, "sotuv");
$m1->work();
$m1->manage();

echo "<br>4 - Animal va Cat<br>";
$cat1 = new Cat("Mushuk", "oq");
$cat1->eat();
$cat1->sound();

echo "<br>5 - Device va Laptop<br>";
$l1 = new Laptop("HP", 8000000, 8, 512);
$l1->turnOn();
$l1->getSpecs();
