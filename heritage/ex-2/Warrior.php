<?php

class Warrior extends Character
{

    public function __construct(int $life, string $name, private string $energy)
    {
        $this->life = $life;
        $this->name = $name;
    }

    public function getEnergy(): string
    {
        return $this->energy;
    }

    public function setEnergy(string $energy): void
    {
        $this->energy = $energy;
    }

}

?>