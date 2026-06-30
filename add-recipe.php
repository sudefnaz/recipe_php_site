<?php
if (!defined('DB_HOST')) {
    require_once 'config.php';
}

$user = get_current_user();
if (!$user) {
    redirect('login.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $category = $_POST['category'] ?? '';
    $prep_time = (int)($_POST['prep_time'] ?? 0);
    $cook_time = (int)($_POST['cook_time'] ?? 0);
    $servings = (int)($_POST['servings'] ?? 0);
    $image_url = $_POST['image_url'] ?? 'https://via.placeholder.com/400x300?text=Recipe';

    if (empty($title) || empty($description) || empty($category)) {
        $error = "Lütfen tüm alanları doldurun.";
    } else {
        // Tarifi ekle
        $stmt = $pdo->prepare("
            INSERT INTO recipes (user_id, title, description, category, prep_time, cook_time, servings, image_url)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->execute([$user['id'], $title, $description, $category, $prep_time, $cook_time, $servings, $image_url]);
        $recipe_id = $pdo->lastInsertId();

        // Malzemeleri ekle
        $ingredients = $_POST['ingredients'] ?? [];
        foreach ($ingredients as $ingredient) {
            if (!empty($ingredient['name'])) {
                $stmt = $pdo->prepare("
                    INSERT INTO ingredients (recipe_id, name, quantity, unit)
                    VALUES (?, ?, ?, ?)
                ");
                $stmt->execute([
                    $recipe_id,
                    $ingredient['name'],
                    $ingredient['quantity'] ?? '',
                    $ingredient['unit'] ?? ''
                ]);
            }
        }

        // Adımları ekle
        $steps = $_POST['steps'] ?? [];
        $step_order = 1;
        foreach ($steps as $step) {
            if (!empty($step['description'])) {
                $stmt = $pdo->prepare("
                    INSERT INTO steps (recipe_id, step_order, description)
                    VALUES (?, ?, ?)
                ");
                $stmt->execute([$recipe_id, $step_order, $step['description']]);
                $step_order++;
            }
        }

        redirect("recipe.php?id=$recipe_id");
    }
}
?>

<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tarif Ekle - Yemek Tarifleri</title>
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
                <a href="profile.php?id=<?php echo $user['id']; ?>">Profilim</a>
                <a href="logout.php">Çıkış</a>
            </nav>
        </div>
    </header>

    <div class="container" style="padding: 40px 20px; max-width: 800px;">
        <h1 style="font-family: 'Playfair Display', serif; font-size: 36px; margin-bottom: 30px;">Yeni Tarif Ekle</h1>

        <?php if (isset($error)): ?>
            <div class="alert alert-error"><?php echo escape($error); ?></div>
        <?php endif; ?>

        <form method="POST" style="background-color: var(--card); padding: 30px; border-radius: 12px; box-shadow: var(--shadow);">
            <!-- Temel Bilgiler -->
            <fieldset style="border: none; margin-bottom: 30px;">
                <legend style="font-size: 18px; font-weight: 600; margin-bottom: 20px;">Temel Bilgiler</legend>

                <div class="form-group">
                    <label for="title">Tarif Başlığı *</label>
                    <input type="text" id="title" name="title" required>
                </div>

                <div class="form-group">
                    <label for="description">Açıklama *</label>
                    <textarea id="description" name="description" required></textarea>
                </div>

                <div class="form-group">
                    <label for="category">Kategori *</label>
                    <select id="category" name="category" required>
                        <option value="">Seçin...</option>
                        <option value="Kahvaltı">Kahvaltı</option>
                        <option value="Öğle Yemeği">Öğle Yemeği</option>
                        <option value="Akşam Yemeği">Akşam Yemeği</option>
                        <option value="Tatlı">Tatlı</option>
                        <option value="Atıştırmalık">Atıştırmalık</option>
                        <option value="İçecek">İçecek</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="image_url">Resim URL'si</label>
                    <input type="url" id="image_url" name="image_url" placeholder="https://...">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px;">
                    <div class="form-group">
                        <label for="prep_time">Hazırlık Süresi (dk)</label>
                        <input type="number" id="prep_time" name="prep_time" min="0">
                    </div>
                    <div class="form-group">
                        <label for="cook_time">Pişirme Süresi (dk)</label>
                        <input type="number" id="cook_time" name="cook_time" min="0">
                    </div>
                    <div class="form-group">
                        <label for="servings">Porsiyon (kişi)</label>
                        <input type="number" id="servings" name="servings" min="1">
                    </div>
                </div>
            </fieldset>

            <!-- Malzemeler -->
            <fieldset style="border: none; margin-bottom: 30px;">
                <legend style="font-size: 18px; font-weight: 600; margin-bottom: 20px;">Malzemeler</legend>
                <div id="ingredients-container">
                    <div class="ingredient-row" style="display: grid; grid-template-columns: 2fr 1fr 1fr auto; gap: 10px; margin-bottom: 10px;">
                        <input type="text" name="ingredients[0][name]" placeholder="Malzeme adı" class="form-group" style="margin-bottom: 0;">
                        <input type="text" name="ingredients[0][quantity]" placeholder="Miktar" class="form-group" style="margin-bottom: 0;">
                        <input type="text" name="ingredients[0][unit]" placeholder="Birim" class="form-group" style="margin-bottom: 0;">
                        <button type="button" class="btn btn-secondary" onclick="removeIngredient(this)">Sil</button>
                    </div>
                </div>
                <button type="button" class="btn btn-secondary" onclick="addIngredient()">+ Malzeme Ekle</button>
            </fieldset>

            <!-- Adımlar -->
            <fieldset style="border: none; margin-bottom: 30px;">
                <legend style="font-size: 18px; font-weight: 600; margin-bottom: 20px;">Hazırlanış Adımları</legend>
                <div id="steps-container">
                    <div class="step-row" style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 5px; font-weight: 500;">Adım 1</label>
                        <textarea name="steps[0][description]" placeholder="Adımı açıklayın..." style="width: 100%; padding: 12px; border: 1px solid var(--border); border-radius: 8px; font-family: inherit;"></textarea>
                        <button type="button" class="btn btn-secondary" onclick="removeStep(this)" style="margin-top: 10px;">Sil</button>
                    </div>
                </div>
                <button type="button" class="btn btn-secondary" onclick="addStep()">+ Adım Ekle</button>
            </fieldset>

            <!-- Buttons -->
            <div style="display: flex; gap: 10px;">
                <button type="submit" class="btn btn-primary">Tarifi Kaydet</button>
                <a href="index.php" class="btn btn-secondary">İptal</a>
            </div>
        </form>
    </div>

    <script>
        let ingredientCount = 1;
        let stepCount = 1;

        function addIngredient() {
            const container = document.getElementById('ingredients-container');
            const row = document.createElement('div');
            row.className = 'ingredient-row';
            row.style.cssText = 'display: grid; grid-template-columns: 2fr 1fr 1fr auto; gap: 10px; margin-bottom: 10px;';
            row.innerHTML = `
                <input type="text" name="ingredients[${ingredientCount}][name]" placeholder="Malzeme adı" class="form-group" style="margin-bottom: 0;">
                <input type="text" name="ingredients[${ingredientCount}][quantity]" placeholder="Miktar" class="form-group" style="margin-bottom: 0;">
                <input type="text" name="ingredients[${ingredientCount}][unit]" placeholder="Birim" class="form-group" style="margin-bottom: 0;">
                <button type="button" class="btn btn-secondary" onclick="removeIngredient(this)">Sil</button>
            `;
            container.appendChild(row);
            ingredientCount++;
        }

        function removeIngredient(btn) {
            btn.parentElement.remove();
        }

        function addStep() {
            const container = document.getElementById('steps-container');
            const row = document.createElement('div');
            row.className = 'step-row';
            row.style.marginBottom = '15px';
            row.innerHTML = `
                <label style="display: block; margin-bottom: 5px; font-weight: 500;">Adım ${stepCount + 1}</label>
                <textarea name="steps[${stepCount}][description]" placeholder="Adımı açıklayın..." style="width: 100%; padding: 12px; border: 1px solid var(--border); border-radius: 8px; font-family: inherit;"></textarea>
                <button type="button" class="btn btn-secondary" onclick="removeStep(this)" style="margin-top: 10px;">Sil</button>
            `;
            container.appendChild(row);
            stepCount++;
        }

        function removeStep(btn) {
            btn.parentElement.remove();
        }
    </script>

    <!-- Footer -->
    <footer>
        <div class="container">
            <p>&copy; 2026 Yemek Tarifleri. Tüm hakları saklıdır.</p>
        </div>
    </footer>
</body>
</html>
