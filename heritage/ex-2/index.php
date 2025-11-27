<?php

require "Character.php";
require "Mage.php";
require "Warrior.php";

$perso1 = new Character();
$perso2 = new Warrior(8500, "Sneaky Golem", "High");
$perso3 = new Mage(40, "Jew", 10000);

$perso1-> introduce();
$perso2-> introduce();
$perso3-> introduce();

echo "Je suis " . $perso2->getName() . " et j'ai " . $perso2->getLife() . " points de vie. Mon niveau d'énergie est de : " . $perso2->getEnergy() . "<br>";
echo "Je suis " . $perso3->getName() . " et j'ai " . $perso3->getLife() . " points de vie. Mon niveau de mana est de : " . $perso3->getMana() . "<br>";

?>