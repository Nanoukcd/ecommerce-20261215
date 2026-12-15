<?php foreach ($categories as $categorie): ?>

    <li>
        <a href="/categorie/<?= $categorie['id'] ?>">
            <?= htmlspecialchars($categorie['nom']) ?>
        </a>
    </li>

<?php endforeach; ?>