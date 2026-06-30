<?php
if (!defined('DB_HOST')) {
    require_once 'config.php';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';

    if (empty($name) || empty($email) || empty($password) || empty($password_confirm)) {
        $error = "Lütfen tüm alanları doldurun.";
    } elseif ($password !== $password_confirm) {
        $error = "Şifreler eşleşmiyor.";
    } elseif (strlen($password) < 6) {
        $error = "Şifre en az 6 karakter olmalıdır.";
    } else {
        // E-posta zaten var mı kontrol et
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = "Bu e-posta zaten kullanılıyor.";
        } else {
            // Yeni kullanıcı ekle
            $hashed_password = hash('sha256', $password);
            $stmt = $pdo->prepare("INSERT INTO users (name, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$name, $email, $hashed_password]);

            $_SESSION['user_id'] = $pdo->lastInsertId();
            redirect('index.php');
        }
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kayıt Ol - Yemek Tarifleri</title>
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
                <a href="login.php">Giriş Yap</a>
            </nav>
        </div>
    </header>

    <div class="container" style="padding: 60px 20px; max-width: 400px; margin: 0 auto;">
        <h1 style="font-family: 'Playfair Display', serif; font-size: 32px; text-align: center; margin-bottom: 30px;">Kayıt Ol</h1>

        <?php if (isset($error)): ?>
            <div class="alert alert-error"><?php echo escape($error); ?></div>
        <?php endif; ?>

        <form method="POST" style="background-color: var(--card); padding: 30px; border-radius: 12px; box-shadow: var(--shadow);">
            <div class="form-group">
                <label for="name">Ad Soyad</label>
                <input type="text" id="name" name="name" required>
            </div>

            <div class="form-group">
                <label for="email">E-posta</label>
                <input type="email" id="email" name="email" required>
            </div>

            <div class="form-group">
                <label for="password">Şifre</label>
                <input type="password" id="password" name="password" required>
            </div>

            <div class="form-group">
                <label for="password_confirm">Şifre Tekrar</label>
                <input type="password" id="password_confirm" name="password_confirm" required>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; text-align: center;">Kayıt Ol</button>

            <p style="text-align: center; margin-top: 20px; color: var(--text-muted);">
                Zaten hesabınız var mı? <a href="login.php" style="color: var(--primary);">Giriş yapın</a>
            </p>
        </form>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p>&copy; 2026 Yemek Tarifleri. Tüm hakları saklıdır.</p>
        </div>
    </footer>
</body>
</html>
