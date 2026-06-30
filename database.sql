-- Veritabanı oluştur
CREATE DATABASE IF NOT EXISTS recipe_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE recipe_db;

-- Kullanıcılar tablosu
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tarifler tablosu
CREATE TABLE IF NOT EXISTS recipes (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT,+
    category VARCHAR(50) NOT NULL,
    prep_time INT,
    cook_time INT,
    servings INT,
    image_url VARCHAR(500),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Malzemeler tablosu
CREATE TABLE IF NOT EXISTS ingredients (
    id INT PRIMARY KEY AUTO_INCREMENT,
    recipe_id INT NOT NULL,
    name VARCHAR(255) NOT NULL,
    quantity VARCHAR(50),
    unit VARCHAR(50),
    FOREIGN KEY (recipe_id) REFERENCES recipes(id) ON DELETE CASCADE
);

-- Hazırlanış adımları tablosu
CREATE TABLE IF NOT EXISTS steps (
    id INT PRIMARY KEY AUTO_INCREMENT,
    recipe_id INT NOT NULL,
    step_order INT NOT NULL,
    description TEXT NOT NULL,
    FOREIGN KEY (recipe_id) REFERENCES recipes(id) ON DELETE CASCADE
);

-- Puanlamalar tablosu
CREATE TABLE IF NOT EXISTS ratings (
    id INT PRIMARY KEY AUTO_INCREMENT,
    recipe_id INT NOT NULL,
    user_id INT NOT NULL,
    rating INT NOT NULL CHECK (rating >= 1 AND rating <= 5),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY unique_rating (recipe_id, user_id),
    FOREIGN KEY (recipe_id) REFERENCES recipes(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Yorumlar tablosu
CREATE TABLE IF NOT EXISTS comments (
    id INT PRIMARY KEY AUTO_INCREMENT,
    recipe_id INT NOT NULL,
    user_id INT NOT NULL,
    comment TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (recipe_id) REFERENCES recipes(id) ON DELETE CASCADE,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Örnek kullanıcı ekle
INSERT INTO users (name, email, password) VALUES 
('Test Kullanıcı', 'test@example.com', SHA2('password123', 256));

-- Örnek tarifler ekle
INSERT INTO recipes (user_id, title, description, category, prep_time, cook_time, servings, image_url) VALUES
(1, 'Klasik Pasta Carbonara', 'İtalyan mutfağının en meşhur pastalarından biri. Kremsi ve lezzetli.', 'Öğle Yemeği', 10, 20, 4, 'https://via.placeholder.com/400x300?text=Pasta+Carbonara'),
(1, 'Çikolatalı Kek', 'Yumuşak ve çikolatalı, tatlı severler için ideal bir kek.', 'Tatlı', 15, 35, 8, 'https://via.placeholder.com/400x300?text=Chocolate+Cake'),
(1, 'Tavuk Şiş', 'Baharat ve limonla marine edilmiş tavuk şişi. Çok lezzetli.', 'Akşam Yemeği', 30, 15, 6, 'https://via.placeholder.com/400x300?text=Chicken+Skewer'),
(1, 'Mısır Çorbası', 'Sıcak ve besleyici, kışın ideal bir çorba.', 'Öğle Yemeği', 10, 25, 4, 'https://via.placeholder.com/400x300?text=Corn+Soup'),
(1, 'Tiramisu', 'İtalyan tatlısı, kahve ve maskarpone peynir ile yapılır.', 'Tatlı', 20, 0, 6, 'https://via.placeholder.com/400x300?text=Tiramisu'),
(1, 'Menemen', 'Türk kahvaltısının vazgeçilmez yemeği.', 'Kahvaltı', 5, 15, 2, 'https://via.placeholder.com/400x300?text=Menemen');

-- Malzemeler ekle (Pasta Carbonara için)
INSERT INTO ingredients (recipe_id, name, quantity, unit) VALUES
(1, 'Spaghetti', '400', 'g'),
(1, 'Guanciale veya Pancetta', '200', 'g'),
(1, 'Yumurta', '4', 'adet'),
(1, 'Parmesan Peyniri', '100', 'g'),
(1, 'Tuz ve Karabiber', 'Tat', 'Tat');

-- Adımlar ekle (Pasta Carbonara için)
INSERT INTO steps (recipe_id, step_order, description) VALUES
(1, 1, 'Tuzlu suda spaghettiyi al dente olana kadar pişirin.'),
(1, 2, 'Guanciale\'yı küçük parçalara kesin ve tavada kızartın.'),
(1, 3, 'Yumurta ve parmesan peynirini karıştırın.'),
(1, 4, 'Sıcak spaghettiyi guanciale ile karıştırın.'),
(1, 5, 'Yumurta karışımını ekleyin ve hızlı bir şekilde karıştırın.');

-- Örnek puanlamalar ekle
INSERT INTO ratings (recipe_id, user_id, rating) VALUES
(1, 1, 5),
(2, 1, 4),
(3, 1, 5);

-- Örnek yorumlar ekle
INSERT INTO comments (recipe_id, user_id, comment) VALUES
(1, 1, 'Harika bir tarif! Çok lezzetli oldu.'),
(2, 1, 'Kek çok yumuşak ve çikolatalı. Tavsiye ederim!'),
(3, 1, 'Tavuk şişi mükemmel. Misafirlere yaptım, hepsi beğendi.');
