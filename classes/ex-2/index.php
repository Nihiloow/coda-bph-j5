<?php

require "Character.php";

$char1 = new Character(1);

echo "Nom complet : " . $char1->getFullname() . "\n";

$char1 -> setFirstName("Sarah");

$char1 -> setLastName("Connor");

echo "Nom complet : " . $char1->getFullname() . "\n";

?>