<?php
if (!defined('DB_HOST')) {
    require_once 'config.php';
}


if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $error = "Lütfen tüm alanları doldurun.";
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && hash('sha256', $password) === $user['password']) {
            $_SESSION['user_id'] = $user['id'];
            redirect('index.php');
        } else {
            $error = "E-posta veya şifre yanlış.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giriş Yap - Yemek Tarifleri</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Lato:wght@300;400;500;700&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <h1>🍽️ Yemek Tarifleri</h1>
            <nav>
                <a href="index.php">Ana Sayfa</a>
                <a href="register.php">Kayıt Ol</a>
            </nav>
        </div>
    </header>

    <div class="container" style="padding: 60px 20px; max-width: 400px; margin: 0 auto;">
        <h1 style="font-family: 'Playfair Display', serif; font-size: 32px; text-align: center; margin-bottom: 30px;">Giriş Yap</h1>

        <?php if (isset($error)): ?>
            <div class="alert alert-error"><?php echo escape($error); ?></div>
        <?php endif; ?>

        <form method="POST" style="background-color: var(--card); padding: 30px; border-radius: 12px; box-shadow: var(--shadow);">
            <div class="form-group">
                <label for="email">E-posta</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-group">
                <label for="password">Şifre</label>
                <input type="password" id="password" name="password" required>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; text-align: center;">Giriş Yap</button>

            <p style="text-align: center; margin-top: 20px; color: var(--text-muted);">
                Hesabınız yok mu? <a href="register.php" style="color: var(--primary);">Kayıt olun</a>
            </p>
        </form>

        <div style="background-color: var(--background); padding: 20px; border-radius: 12px; margin-top: 30px; text-align: center;">
            <p style="color: var(--text-muted); margin-bottom: 10px;">Test hesabı:</p>
            <p style="font-size: 12px; color: var(--text-muted);">
                <strong>E-posta:</strong> test@example.com<br>
                <strong>Şifre:</strong> password123
            </p>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p>&copy; 2026 Yemek Tarifleri. Tüm hakları saklıdır.</p>
        </div>
    </footer>
</body>
</html>
