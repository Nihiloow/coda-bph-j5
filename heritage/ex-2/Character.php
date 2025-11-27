<?php

class Character
{
    protected int $life = 0;
    protected string $name = "Unknown";

    public function __construct() {}

    public function getLife(): int
    {
        return $this->life;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setLife(int $life): void
    {
        $this->life = $life;
    }

    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function introduce(): void
    {
        echo "Bonjour je m'appelle " . $this->name . "<br>";
    }
}

?>