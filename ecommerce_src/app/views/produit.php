
<!-- Bannière de la page -->
<div class="page-heading" id="top">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="inner-content">
                    <h2><?= htmlspecialchars($titre) ?></h2>
                    <span>Découvrez nos produits.</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Liste des produits -->
<section class="section" id="products">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-heading">
                    <h2>Nos produits</h2>
                    <span>Découvrez notre collection.</span>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row">

            <?php foreach ($produits as $produit): ?>

                <div class="col-lg-4">
                    <div class="item">

                        <div class="thumb">
                            <div class="hover-content">
                                <ul>
                                    <li>
                                        <a href="/produit/<?= $produit['id'] ?>">
                                            <i class="fa fa-eye"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="/produit/<?= $produit['id'] ?>">
                                            <i class="fa fa-star"></i>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="/produit/<?= $produit['id'] ?>">
                                            <i class="fa fa-shopping-cart"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>

                            <img
                                src="/assets/images/<?= htmlspecialchars($produit['photo']) ?>"
                                alt="<?= htmlspecialchars($produit['nom']) ?>"
                            >
                        </div>

                        <div class="down-content">
                            <h4><?= htmlspecialchars($produit['nom']) ?></h4>

                            <span>$<?= number_format($produit['prix'], 2) ?></span>

                            <ul class="stars">
                                <?php for ($i = 1; $i <= 5; $i++): ?>
                                    <li>
                                        <?php if ($i <= $produit['note']): ?>
                                            <i class="fa fa-star"></i>
                                        <?php else: ?>
                                            <i class="fa fa-star-o"></i>
                                        <?php endif; ?>
                                    </li>
                                <?php endfor; ?>
                            </ul>
                        </div>

                    </div>
                </div>

            <?php endforeach; ?>

            <?php if (empty($produits)): ?>
                <div class="col-lg-12">
                    <p>Aucun produit dans cette catégorie.</p>
                </div>
            <?php endif; ?>

        </div>
    </div>
</section>
