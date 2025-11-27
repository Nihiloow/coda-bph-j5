<?php

require "User.php";

$perso1 = new User("1", "admin", "admin");
$perso2 = new User("2", "user", "user");

echo "User 1: ID = " . $perso1->getId() . ", Username = " . $perso1->getUsername() . ", Password = " . $perso1->getPassword() . "\n";
echo "User 2: ID = " . $perso2->getId() . ", Username = " . $perso2->getUsername() . ", Password = " . $perso2->getPassword() . "\n";

?>