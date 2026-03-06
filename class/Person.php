<?php

class Person {

    public $firstName;
    public $lastName;

    function sayHello($name){
        return "Hello $name, saya $this->firstName $this->lastName <br>";
    }

    function sayGoodBye($name){
        return "Good Bye $name, dari $this->firstName $this->lastName <br>";
    }

}