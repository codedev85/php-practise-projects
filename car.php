<?php

class Car {

    protected string $brand;
    protected  string $model;
    protected string $color;

//    public function __construct($brand , $model, $color)
//    {
//        $this->brand = $brand;
//        $this->model = $model;
//        $this->color = $color;
//    }


    public function startEngine(){
        echo 'Engine started' ;
    }

    public function stopEngine(){
        echo "Engine stopped";
    }

}

class ElectricCar extends Car {

    public function chargeBattery(){
        echo "Battery charged";
    }

}

$electricCar = new ElectricCar();
$electricCar->startEngine();

//$car = new Car();
//$car->startEngine();