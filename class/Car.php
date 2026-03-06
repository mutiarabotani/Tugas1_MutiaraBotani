<?php

class Car {

    public $name;
    public $brand;

    function startEngine(){
        return "Mobil $this->name brand $this->brand mesin dinyalakan <br>";
    }

    function stopEngine(){
        return "Mobil $this->name brand $this->brand mesin dimatikan <br>";
    }

}