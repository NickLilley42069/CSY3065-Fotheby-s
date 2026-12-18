<?php 
/** @var string $pageTitle */
/** @var string $content */
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($pageTitle) ?> | Fotheby's</title>
    <link rel="stylesheet" href="/templates/customer/css/header.css">
</head>

<body>

    <?php require __DIR__ . "/header.php"; ?>

    <main>
        <?= $content ?>
    </main>

    <?php require __DIR__ . "/footer.php"; ?>

</body>
</html>