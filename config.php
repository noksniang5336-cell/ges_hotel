<?php
$conn = new mysqli("localhost", "root", "", "hotel_app");

if ($conn->connect_error) {
    die("Erreur connexion base de données");
}

session_start();
?>