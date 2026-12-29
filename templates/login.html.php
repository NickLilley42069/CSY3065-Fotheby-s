<?php

session_start();

require_once __DIR__ . '/../database/dbConnect.php';
require_once __DIR__ . '/admin/includes/templateHelper.php';

$error = '';

// Handle login submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $sql = "SELECT adminId, firstName, passwordHash
            FROM Admin
            WHERE email = ?
            AND accountStatus = 'Active'";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);

    $admin = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($admin && password_verify($password, $admin['passwordHash'])) {

        session_regenerate_id(true);

        $_SESSION['adminId'] = $admin['adminId'];
        $_SESSION['adminName'] = $admin['firstName'];

        header("Location: /templates/admin/adminIndex.html.php");
        exit;
    }

    $error = "Invalid email or password.";
}

startTemplate();
?>

<h1>Administrator Login</h1>

<?php if ($error !== ''): ?>
    <p><?= htmlspecialchars($error) ?></p>
<?php endif; ?>

<form method="POST">

    <label for="email">Email Address</label>
    <input type="email" name="email" id="email" required>

    <label for="password">Password</label>
    <input type="password" name="password" id="password" required>

    <button type="submit">Login</button>

</form>

<a href="/templates/customer/index.html.php">
    Customer Website
</a>

<?php endTemplate('Login', false); ?>