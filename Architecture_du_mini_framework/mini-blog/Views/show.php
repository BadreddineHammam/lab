<?php require 'Views/header.php'; ?>

<h1><?= htmlspecialchars($article->title) ?></h1>
<p>Category: <?= htmlspecialchars($article->category->name) ?></p>
<p><?= htmlspecialchars($article->content) ?></p>

<?php require 'Views/footer.php'; ?>
