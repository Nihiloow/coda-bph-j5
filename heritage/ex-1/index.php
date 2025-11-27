<?php

require "Reader.php";

$lecteur1 = new Reader("oui@gmiaou.cop", "non");
$lecteur1->addBookToFavorites("Le livre de la savane");
$lecteur1->addBookToFavorites("Minecraft");
$lecteur1->getBooks();
$lecteur1->removeBookFromFavorites("Le livre de la savane");
$lecteur1->getBooks();
var_dump($lecteur1->login());

?>