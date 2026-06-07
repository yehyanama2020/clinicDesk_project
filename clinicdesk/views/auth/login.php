<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
</head>
<body>

<h2>ClinicDesk Login</h2>

<?php if(isset($_SESSION['error'])): ?>

    <p style="color:red;">
        <?= $_SESSION['error']; ?>
    </p>

    <?php unset($_SESSION['error']); ?>

<?php endif; ?>

<form method="POST"
      action="index.php?page=auth&action=login">

    <label>Email</label>

    <br>

    <input
        type="email"
        name="email"
        required
    >

    <br><br>

    <label>Password</label>

    <br>

    <input
        type="password"
        name="password"
        required
    >

    <br><br>

    <button type="submit">
        Login
    </button>

</form>

</body>
</html>