<?php

function liste_categories() {
    $sql = "SELECT * FROM categorie";

    $stmt = Flight::db()->prepare($sql);
    $stmt->execute();

    return $stmt->fetchAll();
}