
<?php
// 2.3 - Fonction de rendu commune avec FlightPHP

require __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../app/models/categorie.php';
require_once __DIR__ . '/../app/models/produit.php';

Flight::set('flight.views.path', __DIR__ . '/../app/views');

// Connexion à la base de données SQLite
Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function ($pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

// Fonction commune pour afficher une page
function page($vue, $donnees = [])
{
    // Récupérer toutes les catégories depuis la base
    $categories = liste_categories();

    Flight::render('partials/header', [
        'categories' => $categories
    ], 'header');

    Flight::render('partials/footer', [], 'footer');

    Flight::render($vue, $donnees, 'contenu');

    Flight::render('layout', [
        'titre' => $donnees['titre'] ?? 'Hexashop'
    ]);
}

// Route de la page d'accueil
Flight::route('/', function () {
    page('home', ['titre' => 'Accueil']);
});

// Route de la liste des produits
Flight::route('/produits', function () {
    page('produits', ['titre' => 'Nos produits']);
});

// Route de la fiche d'un produit
Flight::route('/produit/@id:[0-9]+', function ($id) {
    page('fiche', [
        'titre' => 'Détail du produit',
        'id' => $id
    ]);
});

// Route pour afficher les produits d'une catégorie
Flight::route('/categorie/@id:[0-9]+', function ($id) {

    $produits = produits_par_categorie($id);
    $categorie = categorie_par_id($id);

    page('produits', [
        'titre' => $categorie ? $categorie['nom'] : 'Catégorie introuvable',
        'produits' => $produits
    ]);

});

Flight::start();
