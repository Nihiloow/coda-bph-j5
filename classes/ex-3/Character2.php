<?php

require "Weapon.php";
class Character {

    private Weapon $weapon;

    public function __construct(private string $name)
    {
        $this->weapon = new Weapon($name, 0);
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getWeapon(): string
    {
        return $this->weapon->getName() . " " . $this->weapon->getDamages();
    }

    public function setWeapon(string $name, int $damages): void
    {
        $this->weapon = new Weapon($name, 10);
    } 

    public function fight(): string
    {
        return "Le personnage " . $this->name . " attaque avec son arme : <br>" . $this->weapon->strike();
    }
}
