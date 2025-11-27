<?php

require "Character2.php";

$perso1 = new Character("Ragnar");
$perso1-> setWeapon("Sword", 10);

echo $perso1->getName();
echo $perso1->getWeapon();

echo $perso1->fight();

?>