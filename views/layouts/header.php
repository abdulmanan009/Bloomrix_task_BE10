<?php

use App\Core\Auth;
use App\Core\Csrf;

Auth::startSession();
$currentUser = Auth::user();
$flash       = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($pageTitle ?? 'Employee Management', ENT_QUOTES, 'UTF-8') ?> — BE10</title>
</head>
<body>
<nav>
    <a href="index.php?route=employees"><strong>Employee Management</strong></a> |
    <?php if ($currentUser): ?>
        <a href="index.php?route=employees">Employees</a> |
        <a href="index.php?route=departments">Departments</a> |
        <span><?= htmlspecialchars($currentUser['name'], ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars($currentUser['role'], ENT_QUOTES, 'UTF-8') ?>)</span>
        <form method="POST" action="index.php?route=logout" style="display:inline;">
            <?= Csrf::field() ?>
            <button type="submit">Logout</button>
        </form>
    <?php else: ?>
        <a href="index.php?route=login">Login</a> |
        <a href="index.php?route=register">Register</a>
    <?php endif; ?>
</nav>
<hr>

<?php if ($flash): ?>
    <p><strong>[<?= strtoupper(htmlspecialchars($flash['type'], ENT_QUOTES, 'UTF-8')) ?>]</strong>
       <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?></p>
<?php endif; ?>