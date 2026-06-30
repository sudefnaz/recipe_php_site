<?php
if (!defined('DB_HOST')) {
    require_once 'config.php';
}

$profile_user_id = $_GET['id'] ?? 0;
$current_user = get_current_user();

// Profil kullanıcısını getir
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$profile_user_id]);
$profile_user = $stmt->fetch();

if (!$profile_user) {
    die("Kullanıcı bulunamadı.");
}

// Kullanıcının tariflerini getir
$stmt = $pdo->prepare("
    SELECT r.*, 
           COALESCE(AVG(ra.rating), 0) as avg_rating,
           COUNT(ra.id) as total_ratings
    FROM recipes r
    LEFT JOIN ratings ra ON r.id = ra.recipe_id
    WHERE r.user_id = ?
    GROUP BY r.id
    ORDER BY r.created_at DESC
");
$stmt->execute([$profile_user_id]);
$recipes = $stmt->fetchAll();

// Kullanıcının verdiği puanları getir
$stmt = $pdo->prepare("
    SELECT r.*, ra.rating
    FROM ratings ra
    LEFT JOIN recipes r ON ra.recipe_id = r.id
    WHERE ra.user_id = ?
    ORDER BY ra.created_at DESC
");
$stmt->execute([$profile_user_id]);
$ratings = $stmt->fetchAll();

// İstatistikler
$recipe_count = count($recipes);
$rating_count = count($ratings);
$avg_recipe_rating = 0;
if ($recipe_count > 0) {
    $total_rating = array_sum(array_map(function($r) { return $r['avg_rating']; }, $recipes));
    $avg_recipe_rating = $total_rating / $recipe_count;
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo escape($profile_user['name']); ?> - Yemek Tarifleri</title>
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
                <?php if ($current_user): ?>
                    <a href="add-recipe.php" class="btn btn-primary">+ Tarif Ekle</a>
                    <a href="profile.php?id=<?php echo $current_user['id']; ?>">Profilim</a>
                    <a href="logout.php">Çıkış</a>
                <?php else: ?>
                    <a href="login.php" class="btn btn-primary">Giriş Yap</a>
                    <a href="register.php">Kayıt Ol</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <div class="container" style="padding: 40px 20px;">
        <!-- Back Button -->
        <a href="index.php" class="btn btn-secondary" style="margin-bottom: 20px;">← Geri</a>

        <!-- Profile Header -->
        <div style="background-color: var(--card); border-radius: 12px; padding: 40px; margin-bottom: 40px; box-shadow: var(--shadow);">
            <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 30px;">
                <div>
                    <h1 style="font-family: 'Playfair Display', serif; font-size: 36px; margin-bottom: 10px;">
                        <?php echo escape($profile_user['name']); ?>
                    </h1>
                    <p style="color: var(--text-muted); font-size: 16px;">
                        <?php echo escape($profile_user['email']); ?>
                    </p>
                </div>
                <?php if ($current_user && $current_user['id'] === $profile_user_id): ?>
                    <a href="add-recipe.php" class="btn btn-primary">Yeni Tarif Ekle</a>
                <?php endif; ?>
            </div>

            <!-- Stats -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 20px;">
                <div style="text-align: center; padding: 20px; background-color: var(--background); border-radius: 8px;">
                    <div style="font-size: 32px; font-weight: bold; color: var(--primary);"><?php echo $recipe_count; ?></div>
                    <div style="color: var(--text-muted); font-size: 14px;">Eklenen Tarif</div>
                </div>
                <div style="text-align: center; padding: 20px; background-color: var(--background); border-radius: 8px;">
                    <div style="font-size: 32px; font-weight: bold; color: var(--primary);"><?php echo $rating_count; ?></div>
                    <div style="color: var(--text-muted); font-size: 14px;">Verilen Puan</div>
                </div>
                <div style="text-align: center; padding: 20px; background-color: var(--background); border-radius: 8px;">
                    <div style="font-size: 32px; font-weight: bold; color: var(--primary);"><?php echo round($avg_recipe_rating, 1); ?></div>
                    <div style="color: var(--text-muted); font-size: 14px;">Ortalama Puan</div>
                </div>
            </div>
        </div>

        <!-- Recipes Section -->
        <section style="margin-bottom: 60px;">
            <h2 style="font-family: 'Playfair Display', serif; font-size: 28px; margin-bottom: 30px;">
                📋 Eklenen Tarifler (<?php echo $recipe_count; ?>)
            </h2>

            <?php if (empty($recipes)): ?>
                <div style="background-color: var(--card); padding: 40px; text-align: center; border-radius: 12px; box-shadow: var(--shadow);">
                    <p style="color: var(--text-muted); font-size: 16px;">
                        <?php echo $current_user && $current_user['id'] === $profile_user_id ? 'Henüz tarif eklemediniz.' : 'Bu kullanıcı henüz tarif eklememişdir.'; ?>
                    </p>
                </div>
            <?php else: ?>
                <div class="grid">
                    <?php foreach ($recipes as $recipe): ?>
                        <div class="card">
                            <img src="<?php echo escape($recipe['image_url']); ?>" alt="<?php echo escape($recipe['title']); ?>" class="card-img">
                            <div class="card-body">
                                <h3 class="card-title"><?php echo escape($recipe['title']); ?></h3>
                                <p class="card-text"><?php echo escape(substr($recipe['description'], 0, 80)); ?>...</p>
                                
                                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                                    <span style="font-size: 12px; background-color: var(--background); padding: 4px 8px; border-radius: 4px;">
                                        <?php echo escape($recipe['category']); ?>
                                    </span>
                                    <span style="font-size: 12px; color: var(--text-muted);">
                                        ⭐ <?php echo round($recipe['avg_rating'], 1); ?> (<?php echo $recipe['total_ratings']; ?>)
                                    </span>
                                </div>

                                <a href="recipe.php?id=<?php echo $recipe['id']; ?>" class="btn btn-primary" style="width: 100%; text-align: center;">
                                    Detayları Gör
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>

        <!-- Ratings Section -->
        <section>
            <h2 style="font-family: 'Playfair Display', serif; font-size: 28px; margin-bottom: 30px;">
                ⭐ Verilen Puanlar (<?php echo $rating_count; ?>)
            </h2>

            <?php if (empty($ratings)): ?>
                <div style="background-color: var(--card); padding: 40px; text-align: center; border-radius: 12px; box-shadow: var(--shadow);">
                    <p style="color: var(--text-muted); font-size: 16px;">
                        <?php echo $current_user && $current_user['id'] === $profile_user_id ? 'Henüz puan vermediniz.' : 'Bu kullanıcı henüz puan vermemişdir.'; ?>
                    </p>
                </div>
            <?php else: ?>
                <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 20px;">
                    <?php foreach ($ratings as $rating): ?>
                        <div style="background-color: var(--card); padding: 20px; border-radius: 12px; box-shadow: var(--shadow);">
                            <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 15px;">
                                <h4 style="font-weight: 600; color: var(--text);">
                                    <?php echo escape($rating['title']); ?>
                                </h4>
                                <span style="color: var(--primary); font-size: 20px; font-weight: bold;">
                                    <?php echo str_repeat('★', $rating['rating']); ?>
                                </span>
                            </div>
                            <p style="color: var(--text-muted); font-size: 12px; margin-bottom: 15px;">
                                <?php echo escape($rating['category']); ?>
                            </p>
                            <a href="recipe.php?id=<?php echo $rating['recipe_id']; ?>" class="btn btn-secondary" style="width: 100%; text-align: center; font-size: 12px;">
                                Tarifi Gör
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p>&copy; 2026 Yemek Tarifleri. Tüm hakları saklıdır.</p>
        </div>
    </footer>
</body>
</html>
