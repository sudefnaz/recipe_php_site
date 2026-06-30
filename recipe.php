<?php
require_once 'config.php';

$recipe_id = $_GET['id'] ?? 0;
$user = get_current_user();

$stmt = $pdo->prepare("SELECT * FROM recipes WHERE id = ?");
$stmt->execute([$recipe_id]);
$recipe = $stmt->fetch();

if (!$recipe || !is_array($recipe)) {
    die("Tarif bulunamadı.");
}

$stmt = $pdo->prepare("SELECT * FROM ingredients WHERE recipe_id = ?");
$stmt->execute([$recipe_id]);
$ingredients = $stmt->fetchAll();

$stmt = $pdo->prepare("SELECT * FROM steps WHERE recipe_id = ? ORDER BY step_order");
$stmt->execute([$recipe_id]);
$steps = $stmt->fetchAll();

$stmt = $pdo->prepare("SELECT c.*, u.name as author FROM comments c LEFT JOIN users u ON c.user_id = u.id WHERE c.recipe_id = ? ORDER BY c.created_at DESC");
$stmt->execute([$recipe_id]);
$comments = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($recipe['title']) ? $recipe['title'] : 'Tarif'; ?></title>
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
        <a href="index.php" class="btn btn-secondary">← Geri</a>

        <h1 style="margin: 20px 0;"><?php echo $recipe['title']; ?></h1>
        <p style="color: #666; margin-bottom: 20px;"><?php echo $recipe['description']; ?></p>

        <h2>📋 Malzemeler</h2>
        <ul>
            <?php if (!empty($ingredients)): ?>
                <?php foreach ($ingredients as $ing): ?>
                    <li><?php echo $ing['name']; ?> - <?php echo $ing['quantity']; ?> <?php echo $ing['unit']; ?></li>
                <?php endforeach; ?>
            <?php else: ?>
                <li>Malzeme bulunamadı</li>
            <?php endif; ?>
        </ul>

        <h2>👨‍🍳 Hazırlanış</h2>
        <ol>
            <?php if (!empty($steps)): ?>
                <?php foreach ($steps as $step): ?>
                    <li><?php echo $step['description']; ?></li>
                <?php endforeach; ?>
            <?php else: ?>
                <li>Adım bulunamadı</li>
            <?php endif; ?>
        </ol>

        <h2>💬 Yorumlar</h2>
        <?php if (!empty($comments)): ?>
            <?php foreach ($comments as $comment): ?>
                <div style="background: #f5f5f5; padding: 15px; margin: 10px 0; border-radius: 8px;">
                    <strong><?php echo isset($comment['author']) ? $comment['author'] : 'Anonim'; ?></strong>  

                    <?php echo $comment['comment']; ?>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p>Henüz yorum yok.</p>
        <?php endif; ?>
    </div>
</body>
</html>
