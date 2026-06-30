# 🍽️ Yemek Tarifi Paylaşım Sitesi (PHP)

Kullanıcıların yemek tarifleri ekleyebileceği, puanlayabileceği ve yorum yapabileceği tam işlevli bir PHP web uygulaması.

## 🚀 Özellikler

- ✅ Kullanıcı kayıt ve giriş sistemi
- ✅ Tarif ekleme, düzenleme ve silme
- ✅ 5-yıldız puanlama sistemi
- ✅ Yorum yazma ve listeleme
- ✅ Kategori filtreleme
- ✅ Arama işlevi
- ✅ Kullanıcı profil sayfası
- ✅ Zarif ve responsive tasarım

## 📋 Kurulum

### 1. XAMPP'de MySQL Veritabanı Oluşturun

1. XAMPP Control Panel'i açın
2. MySQL'i başlatın
3. phpMyAdmin'e gidin: `http://localhost/phpmyadmin`
4. SQL sekmesinde `database.sql` dosyasının içeriğini yapıştırın
5. Çalıştırın

Veya komut satırında:
```bash
mysql -u root < database.sql
```

### 2. Proje Dosyalarını XAMPP'ye Kopyalayın

Proje klasörünü `C:\xampp\htdocs\recipe_sharing_site` konumuna kopyalayın.

### 3. Web Tarayıcısında Açın

```
http://localhost/recipe_sharing_site
```

## 🔐 Test Hesabı

- **E-posta:** test@example.com
- **Şifre:** password123

## 📁 Dosya Yapısı

```
recipe_sharing_site/
├── index.php           # Ana sayfa
├── recipe.php          # Tarif detay sayfası
├── add-recipe.php      # Tarif ekleme formu
├── profile.php         # Kullanıcı profili
├── login.php           # Giriş sayfası
├── register.php        # Kayıt sayfası
├── logout.php          # Çıkış
├── config.php          # Veritabanı bağlantısı
├── style.css           # Stil dosyası
├── database.sql        # Veritabanı şeması
└── README.md           # Bu dosya
```

## 🎨 Tasarım

- **Renk Paleti:** Warm Orange (#D97757)
- **Fontlar:** Playfair Display (başlıklar), Lato (metin)
- **Responsive:** Mobil, tablet ve masaüstü uyumlu

## 🔧 Teknolojiler

- PHP 7.4+
- MySQL 5.7+
- HTML5
- CSS3
- JavaScript

## 📝 Lisans

MIT License

## 👨‍💻 Geliştirici

Yemek Tarifi Paylaşım Sitesi - 2026
