<?php
require_once "propulsionSystem.php";

class ElectricMotor extends PropulsionSystem {

    public function work(): string {
        return "Zumm, zumm";
    }
}
