
<?php
// 2.3 - Contenu de la page d'accueil
?>

<!-- ***** Main Banner Area Start ***** -->
<div class="main-banner" id="top">
    <div class="container-fluid">
        <div class="row">

            <div class="col-lg-6">
                <div class="left-content">
                    <div class="thumb">
                        <div class="inner-content">
                            <h4>We Are Hexashop</h4>
                            <span>Awesome, clean &amp; creative HTML5 Template</span>
                            <div class="main-border-button">
                                <a href="/produits">Purchase Now!</a>
                            </div>
                        </div>
                        <img src="/assets/images/left-banner-image.jpg" alt="Collection Hexashop">
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="right-content">
                    <div class="row">

                        <div class="col-lg-6">
                            <div class="right-first-image">
                                <div class="thumb">
                                    <div class="inner-content">
                                        <h4>Women</h4>
                                        <span>Best Clothes For Women</span>
                                    </div>
                                    <div class="hover-content">
                                        <div class="inner">
                                            <h4>Women</h4>
                                            <p>Discover our collection for women.</p>
                                            <div class="main-border-button">
                                                <a href="/produits">Discover More</a>
                                            </div>
                                        </div>
                                    </div>
                                    <img src="/assets/images/baner-right-image-01.jpg" alt="Women">
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="right-first-image">
                                <div class="thumb">
                                    <div class="inner-content">
                                        <h4>Men</h4>
                                        <span>Best Clothes For Men</span>
                                    </div>
                                    <div class="hover-content">
                                        <div class="inner">
                                            <h4>Men</h4>
                                            <p>Discover our collection for men.</p>
                                            <div class="main-border-button">
                                                <a href="/produits">Discover More</a>
                                            </div>
                                        </div>
                                    </div>
                                    <img src="/assets/images/baner-right-image-02.jpg" alt="Men">
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="right-first-image">
                                <div class="thumb">
                                    <div class="inner-content">
                                        <h4>Kids</h4>
                                        <span>Best Clothes For Kids</span>
                                    </div>
                                    <div class="hover-content">
                                        <div class="inner">
                                            <h4>Kids</h4>
                                            <p>Discover our collection for kids.</p>
                                            <div class="main-border-button">
                                                <a href="/produits">Discover More</a>
                                            </div>
                                        </div>
                                    </div>
                                    <img src="/assets/images/baner-right-image-03.jpg" alt="Kids">
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="right-first-image">
                                <div class="thumb">
                                    <div class="inner-content">
                                        <h4>Accessories</h4>
                                        <span>Best Trend Accessories</span>
                                    </div>
                                    <div class="hover-content">
                                        <div class="inner">
                                            <h4>Accessories</h4>
                                            <p>Discover our accessories collection.</p>
                                            <div class="main-border-button">
                                                <a href="/produits">Discover More</a>
                                            </div>
                                        </div>
                                    </div>
                                    <img src="/assets/images/baner-right-image-04.jpg" alt="Accessories">
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
<!-- ***** Main Banner Area End ***** -->


<!-- ***** Men Area Starts ***** -->
<section class="section" id="men">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="section-heading">
                    <h2>Men's Latest</h2>
                    <span>Details to details is what makes Hexashop different from the other themes.</span>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="men-item-carousel owl-carousel owl-men-item">

                    <?php for ($i = 1; $i <= 4; $i++): ?>
                        <div class="item">
                            <div class="thumb">
                                <div class="hover-content">
                                    <ul>
                                        <li><a href="/produit/1"><i class="fa fa-eye"></i></a></li>
                                        <li><a href="/produit/1"><i class="fa fa-star"></i></a></li>
                                        <li><a href="/produit/1"><i class="fa fa-shopping-cart"></i></a></li>
                                    </ul>
                                </div>
                                <img src="/assets/images/men-0<?= $i === 4 ? 1 : $i ?>.jpg" alt="Men's product">
                            </div>
                            <div class="down-content">
                                <h4>Classic Spring</h4>
                                <span>$120.00</span>
                                <ul class="stars">
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star"></i></li>
                                </ul>
                            </div>
                        </div>
                    <?php endfor; ?>

                </div>
            </div>
        </div>
    </div>
</section>
<!-- ***** Men Area Ends ***** -->


<!-- ***** Women Area Starts ***** -->
<section class="section" id="women">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="section-heading">
                    <h2>Women's Latest</h2>
                    <span>Details to details is what makes Hexashop different from the other themes.</span>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="women-item-carousel owl-carousel owl-women-item">

                    <?php for ($i = 1; $i <= 4; $i++): ?>
                        <div class="item">
                            <div class="thumb">
                                <div class="hover-content">
                                    <ul>
                                        <li><a href="/produit/1"><i class="fa fa-eye"></i></a></li>
                                        <li><a href="/produit/1"><i class="fa fa-star"></i></a></li>
                                        <li><a href="/produit/1"><i class="fa fa-shopping-cart"></i></a></li>
                                    </ul>
                                </div>
                                <img src="/assets/images/women-0<?= $i === 4 ? 1 : $i ?>.jpg" alt="Women's product">
                            </div>
                            <div class="down-content">
                                <h4>New Green Jacket</h4>
                                <span>$75.00</span>
                                <ul class="stars">
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star"></i></li>
                                </ul>
                            </div>
                        </div>
                    <?php endfor; ?>

                </div>
            </div>
        </div>
    </div>
</section>
<!-- ***** Women Area Ends ***** -->


<!-- ***** Kids Area Starts ***** -->
<section class="section" id="kids">
    <div class="container">
        <div class="row">
            <div class="col-lg-6">
                <div class="section-heading">
                    <h2>Kid's Latest</h2>
                    <span>Details to details is what makes Hexashop different from the other themes.</span>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="kid-item-carousel owl-carousel owl-kid-item">

                    <?php for ($i = 1; $i <= 4; $i++): ?>
                        <div class="item">
                            <div class="thumb">
                                <div class="hover-content">
                                    <ul>
                                        <li><a href="/produit/1"><i class="fa fa-eye"></i></a></li>
                                        <li><a href="/produit/1"><i class="fa fa-star"></i></a></li>
                                        <li><a href="/produit/1"><i class="fa fa-shopping-cart"></i></a></li>
                                    </ul>
                                </div>
                                <img src="/assets/images/kid-0<?= $i === 4 ? 1 : $i ?>.jpg" alt="Kid's product">
                            </div>
                            <div class="down-content">
                                <h4>School Collection</h4>
                                <span>$80.00</span>
                                <ul class="stars">
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star"></i></li>
                                    <li><i class="fa fa-star"></i></li>
                                </ul>
                            </div>
                        </div>
                    <?php endfor; ?>

                </div>
            </div>
        </div>
    </div>
</section>
<!-- ***** Kids Area Ends ***** -->


<!-- ***** Explore Area Starts ***** -->
<section class="section" id="explore">
    <div class="container">
        <div class="row">

            <div class="col-lg-6">
                <div class="left-content">
                    <h2>Explore Our Products</h2>

                    <span>
                        You are allowed to use this Hexashop HTML CSS template.
                        You can feel free to modify or edit this layout.
                    </span>

                    <div class="quote">
                        <i class="fa fa-quote-left"></i>
                        <p>
                            You can browse our different collections and discover
                            products that match your style.
                        </p>
                    </div>

                    <p>
                        Hexashop offers a wide selection of clothing and accessories
                        for men, women and children.
                    </p>

                    <p>
                        Explore our products and find the items you are looking for.
                    </p>

                    <div class="main-border-button">
                        <a href="/produits">Discover More</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="right-content">
                    <div class="row">

                        <div class="col-lg-6">
                            <div class="leather">
                                <h4>Leather Bags</h4>
                                <span>Latest Collection</span>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="first-image">
                                <img src="/assets/images/explore-image-01.jpg" alt="Leather bags">
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="second-image">
                                <img src="/assets/images/explore-image-02.jpg" alt="Different products">
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="types">
                                <h4>Different Types</h4>
                                <span>Over 304 Products</span>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
</section>
<!-- ***** Explore Area Ends ***** -->


<!-- ***** Social Area Starts ***** -->
<section class="section" id="social">
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="section-heading">
                    <h2>Social Media</h2>
                    <span>Details to details is what makes Hexashop different from the other themes.</span>
                </div>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row">

            <?php for ($i = 1; $i <= 6; $i++): ?>
                <div class="col-lg-2 col-md-4 col-sm-6">
                    <div class="instagram-item">
                        <img src="/assets/images/instagram-0<?= $i ?>.jpg" alt="Social media image">
                        <div class="icon">
                            <a href="https://www.instagram.com/" target="_blank">
                                <i class="fa fa-instagram"></i>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endfor; ?>

        </div>
    </div>
</section>
<!-- ***** Social Area Ends ***** -->


<!-- ***** Subscribe Area Starts ***** -->
<div class="subscribe">
    <div class="container">
        <div class="row">

            <div class="col-lg-8">
                <div class="section-heading">
                    <h2>By Subscribing To Our Newsletter You Can Get 30% Off</h2>
                    <span>Details to details is what makes Hexashop different from the other themes.</span>
                </div>

                <form id="subscribe" action="" method="get">
                    <div class="row">

                        <div class="col-lg-5">
                            <fieldset>
                                <input
                                    name="name"
                                    type="text"
                                    id="name"
                                    placeholder="Your Name"
                                    required
                                >
                            </fieldset>
                        </div>

                        <div class="col-lg-5">
                            <fieldset>
                                <input
                                    name="email"
                                    type="email"
                                    id="email"
                                    placeholder="Your Email Address"
                                    required
                                >
                            </fieldset>
                        </div>

                        <div class="col-lg-2">
                            <fieldset>
                                <button type="submit" id="form-submit" class="main-dark-button">
                                    <i class="fa fa-paper-plane"></i>
                                </button>
                            </fieldset>
                        </div>

                    </div>
                </form>
            </div>

            <div class="col-lg-4">
                <div class="row">

                    <div class="col-6">
                        <ul>
                            <li>Store Location:<br><span>Sunny Isles Beach, FL 33160, United States</span></li>
                            <li>Phone:<br><span>010-020-0340</span></li>
                            <li>Office Location:<br><span>North Miami Beach</span></li>
                        </ul>
                    </div>

                    <div class="col-6">
                        <ul>
                            <li>Work Hours:<br><span>07:30 AM - 9:30 PM Daily</span></li>
                            <li>Email:<br><span>info@company.com</span></li>
                            <li>Social Media:<br><span>Facebook, Instagram, Behance, LinkedIn</span></li>
                        </ul>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

