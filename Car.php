<?php

require_once "Tire.php";
require_once "ICEngine.php";
require_once "ElectricMotor.php";

class Car {

    private $tires;
    public array $propulsionSystems = [];

    public function __construct(
        public $color,
        public $brand,
        private $releaseYear,
        private $propulsionType
    ) {

        // 4 riepas (bez for cikla)
        $this->tires[0] = new Tire(16, 32);
        $this->tires[1] = new Tire(16, 32);
        $this->tires[2] = new Tire(16, 32);
        $this->tires[3] = new Tire(16, 32);

        // Motori atkarībā no propulsionType
        if ($this->propulsionType === "ICE") {
            $this->propulsionSystems[] =
                new ICEngine(150, "Petrol", 0.35, 2.0, 4);
        }

        if ($this->propulsionType === "Electric") {
            $this->propulsionSystems[] =
                new ElectricMotor(120, "Electricity", 0.9);
        }

        if ($this->propulsionType === "Hybrid") {
            $this->propulsionSystems[] =
                new ICEngine(120, "Petrol", 0.35, 1.8, 4);

            $this->propulsionSystems[] =
                new ElectricMotor(80, "Electricity", 0.95);
        }
    }

    public function move() {
        return "The car is moving.";
    }

    public function makeNoise() {
        return "Beep, beep!";
    }
}
