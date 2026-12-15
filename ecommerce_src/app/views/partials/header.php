<<<<<<< Updated upstream
<?php foreach ($categories as $categorie): ?>

    <li>
        <a href="/categorie/<?= $categorie['id'] ?>">
            <?= htmlspecialchars($categorie['nom']) ?>
        </a>
    </li>

<?php endforeach; ?>
=======

<?php
// 2.3 - Header commun extrait des pages Hexashop
?>

<!-- Preloader -->
<div id="preloader">
    <div class="jumper">
        <div></div>
        <div></div>
        <div></div>
    </div>
</div>

<!-- Header Area -->
<header class="header-area header-sticky">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <nav class="main-nav">

                    <!-- Logo -->
                    <a href="/" class="logo">
                        <img src="/assets/images/logo.png" alt="Hexashop">
                    </a>

                    <!-- Menu -->
                    <ul class="nav">
                        <li><a href="/">Accueil</a></li>
                        <li><a href="/#men">Homme</a></li>
                        <li><a href="/#women">Femme</a></li>
                        <li><a href="/#kids">Enfant</a></li>

                        <li class="submenu">
                            <a href="javascript:;">Pages</a>
                            <ul>
                                <li><a href="/">Accueil</a></li>
                                <li><a href="/produits">Produits</a></li>
                                <li><a href="/produit/1">Fiche produit</a></li>
                            </ul>
                        </li>

                        <li><a href="/#explore">Explorer</a></li>
                    </ul>

                    <a class="menu-trigger">
                        <span>Menu</span>
                    </a>

                </nav>
            </div>
        </div>
    </div>
</header>
>>>>>>> Stashed changes
