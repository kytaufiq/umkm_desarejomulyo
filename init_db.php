<?php
/**
 * ================================================
 *  UMKM Desa Rejomulyo – Inisialisasi Database
 * ================================================
 *  Jalankan file ini SEKALI saja via browser atau CLI:
 *    Browser : http://localhost:8000/init_db.php?key=init_rejomulyo
 *    CLI     : php init_db.php
 *
 *  Script ini akan:
 *   1. Membuat file database.sqlite
 *   2. Membuat tabel `products`
 *   3. Mengisi data produk contoh
 * ================================================
 */

// Keamanan: butuh secret key jika diakses via browser
if (php_sapi_name() !== 'cli') {
    $secret = $_GET['key'] ?? '';
    if ($secret !== 'init_rejomulyo') {
        http_response_code(403);
        die('<h2 style="font-family:sans-serif;color:red">403 Forbidden – Butuh key yang benar.<br>Tambahkan <code>?key=init_rejomulyo</code> di URL.</h2>');
    }
}

$dbPath = __DIR__ . '/database.sqlite';

try {
    $pdo = new PDO('sqlite:' . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // ── Buat tabel products ──────────────────────────────────
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS products (
            id            INTEGER PRIMARY KEY AUTOINCREMENT,
            name          TEXT    NOT NULL,
            category      TEXT    NOT NULL DEFAULT 'Umum',
            price         INTEGER NOT NULL DEFAULT 0,
            description   TEXT    NOT NULL DEFAULT '',
            seller        TEXT    NOT NULL DEFAULT '',
            location      TEXT    NOT NULL DEFAULT '',
            image_url     TEXT    NOT NULL DEFAULT '',
            whatsapp_link TEXT    NOT NULL DEFAULT '',
            maps_url      TEXT             DEFAULT '',
            created_at    DATETIME DEFAULT (datetime('now','localtime'))
        )
    ");

    // ── Buat tabel categories ──────────────────────────────
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS categories (
            id   INTEGER PRIMARY KEY AUTOINCREMENT,
            name TEXT NOT NULL UNIQUE
        )
    ");

    // Isi kategori awal jika kosong
    $catCount = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
    if ($catCount == 0) {
        $insKat = $pdo->prepare("INSERT OR IGNORE INTO categories (name) VALUES (?)");
        foreach (['Camilan', 'Makanan Tradisional', 'Minuman', 'Kerajinan'] as $kat) {
            $insKat->execute([$kat]);
        }
    }

    // ── Cek apakah sudah ada data ────────────────────────────
    $existing = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();

    if ($existing == 0) {
        // ── Insert data produk contoh ────────────────────────
        $insert = $pdo->prepare("
            INSERT INTO products (name, category, price, description, seller, location, image_url, whatsapp_link)
            VALUES (:name, :category, :price, :description, :seller, :location, :image_url, :whatsapp_link)
        ");

        $produkContoh = [
            [
                'name' => 'Keripik Tempe Original',
                'category' => 'Camilan',
                'price' => 15000,
                'description' => 'Keripik tempe renyah buatan rumahan dengan bahan pilihan tanpa pengawet. Tersedia rasa original dan pedas. Cocok untuk oleh-oleh khas Rejomulyo.',
                'seller' => 'Bu Sari – UMKM Tempe Rejomulyo',
                'location' => 'RT 03 / RW 01, Desa Rejomulyo',
                'image_url' => 'https://images.unsplash.com/photo-1604329760661-e71dc83f8f26?w=400&q=80',
                'whatsapp_link' => '6281329296784',
            ],
            [
                'name' => 'Emping Melinjo Pedas Manis',
                'category' => 'Camilan',
                'price' => 20000,
                'description' => 'Emping melinjo pilihan, digoreng kering dengan bumbu pedas manis yang meresap. Kemasan 250g, tahan 3 bulan.',
                'seller' => 'Pak Hadi – UD Melinjo Jaya',
                'location' => 'RT 05 / RW 02, Desa Rejomulyo',
                'image_url' => 'https://images.unsplash.com/photo-1547592180-85f173990554?w=400&q=80',
                'whatsapp_link' => '6281298765432',
            ],
            [
                'name' => 'Jenang Tradisional Rejomulyo',
                'category' => 'Makanan Tradisional',
                'price' => 25000,
                'description' => 'Jenang legit khas Rejomulyo dibuat dari ketan, santan, dan gula jawa asli. Dibungkus daun pisang untuk aroma alami yang khas.',
                'seller' => 'Bu Parti – Jenang Bu Parti',
                'location' => 'RT 02 / RW 01, Desa Rejomulyo',
                'image_url' => 'https://images.unsplash.com/photo-1555507036-ab1f4038808a?w=400&q=80',
                'whatsapp_link' => '6281312345678',
            ],
            [
                'name' => 'Mie Lethek Homemade',
                'category' => 'Makanan Tradisional',
                'price' => 18000,
                'description' => 'Mie lethek khas desa berbahan singkong, diproses secara tradisional tanpa pewarna. Cocok untuk masak mie goreng atau mie rebus.',
                'seller' => 'Pak Slamet – Mie Lethek Asri',
                'location' => 'RT 07 / RW 03, Desa Rejomulyo',
                'image_url' => 'https://images.unsplash.com/photo-1569050467447-ce54b3bbc37d?w=400&q=80',
                'whatsapp_link' => '6281387654321',
            ],
            [
                'name' => 'Kopi Robusta Rejomulyo',
                'category' => 'Minuman',
                'price' => 40000,
                'description' => 'Kopi robusta asli petani lokal, sangrai manual untuk cita rasa penuh. Kemasan 200g, tersedia bubuk kasar & halus.',
                'seller' => 'Pak Bimo – Kopi Nusantara',
                'location' => 'RT 01 / RW 02, Desa Rejomulyo',
                'image_url' => 'https://images.unsplash.com/photo-1559056199-641a0ac8b55e?w=400&q=80',
                'whatsapp_link' => '6281456789012',
            ],
            [
                'name' => 'Teh Herbal Jahe Merah',
                'category' => 'Minuman',
                'price' => 22000,
                'description' => 'Teh herbal campuran jahe merah, kayu manis, dan cengkeh. Minuman hangat berkhasiat untuk daya tahan tubuh. Tanpa bahan kimia.',
                'seller' => 'Bu Yanti – Herbal Sehat Desa',
                'location' => 'RT 04 / RW 02, Desa Rejomulyo',
                'image_url' => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?w=400&q=80',
                'whatsapp_link' => '6281523456789',
            ],
            [
                'name' => 'Batik Tulis Motif Desa',
                'category' => 'Kerajinan',
                'price' => 150000,
                'description' => 'Batik tulis tangan dengan motif khas Rejomulyo. Dibuat oleh pengrajin lokal dengan teknik tradisional turun-temurun. Kain primis 2.5m.',
                'seller' => 'Bu Dewi – Batik Rejomulyo',
                'location' => 'RT 06 / RW 03, Desa Rejomulyo',
                'image_url' => 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?w=400&q=80',
                'whatsapp_link' => '6281634567890',
            ],
            [
                'name' => 'Anyaman Bambu Keranjang',
                'category' => 'Kerajinan',
                'price' => 45000,
                'description' => 'Keranjang anyaman bambu handmade berkualitas tinggi. Tersedia berbagai ukuran untuk keperluan dapur, dekorasi, atau oleh-oleh.',
                'seller' => 'Pak Tono – Kerajinan Bambu Jaya',
                'location' => 'RT 08 / RW 04, Desa Rejomulyo',
                'image_url' => 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=400&q=80',
                'whatsapp_link' => '6281745678901',
            ],
        ];

        foreach ($produkContoh as $p) {
            $insert->execute($p);
        }

        $msg = "✅ Database berhasil dibuat dan diisi <strong>" . count($produkContoh) . " produk</strong> contoh!";
    } else {
        $msg = "ℹ️ Database sudah ada dengan <strong>{$existing} produk</strong>. Tidak ada perubahan.";
    }

    // ── Output sukses ────────────────────────────────────────
    if (php_sapi_name() === 'cli') {
        echo strip_tags($msg) . "\n";
        echo "Path database: {$dbPath}\n";
    } else {
        echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8">
        <title>Init DB – UMKM Rejomulyo</title>
        <style>
          body { font-family: sans-serif; max-width: 600px; margin: 80px auto; padding: 0 20px; }
          .box { background: #f0fdf4; border: 1.5px solid #22c55e; border-radius: 12px; padding: 28px 32px; }
          .box h2 { color: #15803d; margin-top: 0; }
          .box p { color: #166534; }
          a { color: #16a34a; font-weight: bold; }
        </style></head><body>
        <div class="box">
          <h2>🗄️ Inisialisasi Database</h2>
          <p>' . $msg . '</p>
          <p>File: <code>' . $dbPath . '</code></p>
          <p><a href="index.php">→ Buka Website Katalog</a></p>
        </div></body></html>';
    }

} catch (PDOException $e) {
    $errMsg = "❌ Gagal membuat database: " . $e->getMessage();
    if (php_sapi_name() === 'cli') {
        echo $errMsg . "\n";
    } else {
        http_response_code(500);
        echo '<h2 style="font-family:sans-serif;color:red">' . htmlspecialchars($errMsg) . '</h2>';
    }
}
