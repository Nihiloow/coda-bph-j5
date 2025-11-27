<?php

require "connexion.php";
require "User.php";

$superman = [
	"first_name" => "Clark",
	"last_name" => "Kent",
	"email" => "clark.kent@test.fr"
];

$character1 = new UserSQL($superman["first_name"], $superman["last_name"], $superman["email"]);

$query = $db->prepare("SELECT * FROM users WHERE id = 1;");
$query->execute();

$result = $query->fetch(PDO::FETCH_ASSOC);

$character2 = new UserSQL($result["first_name"], $result["last_name"], $result["email"]);

$query_all = $db->prepare("SELECT * FROM users;");
$query_all->execute();

$result_all = $query_all->fetchAll(PDO::FETCH_ASSOC);

$users = [];

foreach ($result_all as $utilisateur) 
    {
        array_push($users, new UserSQL($utilisateur["first_name"], $utilisateur["last_name"], $utilisateur["email"]));
    }

$query = $db->prepare("INSERT INTO users (first_name, last_name, email) VALUES (:first_name, :last_name, :email)");

$query->execute([
    'first_name' => $character1->getFirstName(),
    'last_name' => $character1->getLastName(),
    'email' => $character1->getEmail()]);

$id = $db->lastInsertId();

?>