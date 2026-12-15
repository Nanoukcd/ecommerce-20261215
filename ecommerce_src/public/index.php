
<?php
// 2.3 - Fonction de rendu commune avec FlightPHP

require __DIR__ . '/../vendor/autoload.php';

Flight::set('flight.views.path', __DIR__ . '/../app/views');

// Connexion à la base de données SQLite
Flight::register('db', 'PDO', ['sqlite:' . __DIR__ . '/../data/shop.db'], function ($pdo) {
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
});

// Fonction commune pour afficher une page
function page($vue, $donnees = [])
{
    Flight::render('partials/header', [
        'categories' => $donnees['categories'] ?? []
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
Flight::route('/produit/@id', function ($id) {
    page('fiche', [
        'titre' => 'Détail du produit',
        'id' => $id
    ]);
});

Flight::start();
