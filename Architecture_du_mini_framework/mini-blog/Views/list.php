<?php require 'Views/header.php'; ?>

<h1><?= htmlspecialchars($heading) ?></h1>

<?php foreach ($articles as $article): ?>
    <h2>
        <a href="index.php?page=article&id=<?= $article->id ?>">
            <?= htmlspecialchars($article->title) ?>
        </a>
    </h2>
    <p>Category: <?= htmlspecialchars($article->category->name) ?></p>
<?php endforeach; ?>

<?php require 'Views/footer.php'; ?>
