
<?php

// Récupérer les produits d'une catégorie
function produits_par_categorie($idCategorie)
{
    $sql = "SELECT * FROM produit WHERE categorie_id = :id";

    $stmt = Flight::db()->prepare($sql);

    $stmt->execute([
        ':id' => $idCategorie
    ]);

    return $stmt->fetchAll();
}

function categorie_par_id($idCategorie)
{
    $sql = "SELECT * FROM categorie WHERE id = :id";

    $stmt = Flight::db()->prepare($sql);
    $stmt->execute([':id' => $idCategorie]);

    return $stmt->fetch();
}
