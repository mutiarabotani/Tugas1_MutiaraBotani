<?php

require_once "class/Person.php";
require_once "class/Car.php";

$eko = new Person();
$eko->firstName = "Eko";
$eko->lastName = "Eko";

$joko = new Person();
$joko->firstName = "Joko";
$joko->lastName = "Nugroho";

$budi = new Person();
$budi->firstName = "Budi";
$budi->lastName = "Nugraha";

echo $eko->sayHello("Mutiara");
echo $joko->sayHello("Mutiara");
echo $budi->sayGoodBye("Mutiara");

echo "<hr>";

$avanza = new Car();
$avanza->name = "Avanza";
$avanza->brand = "Toyota";

$almaz = new Car();
$almaz->name = "Almaz";
$almaz->brand = "Wuling";

$mobilio = new Car();
$mobilio->name = "Mobilio";
$mobilio->brand = "Honda";

echo $avanza->startEngine();
echo $almaz->startEngine();
echo $mobilio->stopEngine();

?>