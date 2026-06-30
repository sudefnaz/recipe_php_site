<?php
require_once 'config.php';

$user = get_current_user();
$recipes = $pdo->query("SELECT * FROM recipes ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yemek Tarifleri</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header>
        <div class="container">
            <h1>🍽️ Yemek Tarifleri</h1>
            <nav>
                <a href="index.php">Ana Sayfa</a>
                <?php if (is_array($user)): ?>
                    <a href="add-recipe.php">+ Tarif Ekle</a>
                    <a href="profile.php?id=<?php echo $user['id']; ?>">Profilim</a>
                    <a href="logout.php">Çıkış</a>
                <?php else: ?>
                    <a href="login.php">Giriş Yap</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <div class="container" style="padding: 40px 20px;">
        <h2>Tarifler</h2>
        <div class="grid">
            <?php foreach ($recipes as $recipe): ?>
                <div class="card">
                    <img src="<?php echo $recipe['image_url']; ?>" alt="<?php echo $recipe['title']; ?>" class="card-img" style="height: 200px; object-fit: cover;">
                    <div class="card-body">
                        <h3><?php echo $recipe['title']; ?></h3>
                        <p><?php echo substr($recipe['description'], 0, 80); ?>...</p>
                        <a href="recipe.php?id=<?php echo $recipe['id']; ?>" class="btn btn-primary">Detayları Gör</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
