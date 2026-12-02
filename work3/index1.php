<?php

interface Pet {
    public function play();
}

abstract class Animal {
    public $name;

    public function __construct($name) {
        $this->name = $name;
    }

    abstract public function makeSound();

    public function introduce() {
        echo "Меня зовут {$this->name}, а я говорю: " . $this->makeSound() . "<br>";
    }
}

class Dog extends Animal implements Pet {
    public function makeSound() {
        return "Гав!";
    }

    public function play() {
        echo "{$this->name} приносит мячик<br>";
    }
}

class Cat extends Animal implements Pet {
    public function makeSound() {
        return "Мяу!";
    }

    public function play() {
        echo "{$this->name} играет с клубком<br>";
    }
}

class Cow extends Animal {
    public function makeSound() {
        return "Му-у!";
    }
}

$animals = [
    new Dog("Бобик"),
    new Cat("Мурка"),
    new Cow("Бурёнка")
];

echo "<h3>Знакомство:</h3>";
foreach ($animals as $animal) {
    $animal->introduce();
}

echo "<h3>Игры домашних:</h3>";
foreach ($animals as $animal) {
    if ($animal instanceof Pet) {
        $animal->play();
    }
}
?>