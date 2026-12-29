<body>

    <?php require __DIR__ . '/header.php'; ?>

    <?php if ($showNav): ?>
        <?php require __DIR__ . '/nav.php'; ?>
    <?php endif; ?>

    <main>
        <?= $content ?>
    </main>

    <?php require __DIR__ . '/footer.php'; ?>

</body>