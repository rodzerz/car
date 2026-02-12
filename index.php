<?php

require_once "Car.php";

$car = new Car("Red", "Audi", 1980, "Hybrid");

echo $car->makeNoise();
echo "<br><br>";

foreach ($car->propulsionSystems as $engine) {
    echo $engine->work() . "<br>";
}

echo "<pre>";
print_r($car);
echo "</pre>";
