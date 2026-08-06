<?php
/**
 * ================================================
 *  UMKM Desa Rejomulyo – REST API Backend
 * ================================================
 *  Endpoint: api.php?action=<nama_aksi>
 *
 *  GET  : get_products, check_auth, get_categories
 *  POST : login, logout, add_product, edit_product,
 *         delete_product, upload_image,
 *         add_category, delete_category
 * ================================================
 */

// ── Konfigurasi Admin (hard-coded) ──────────────────────────
define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD', 'rejomulyo2026');
define('ADMIN_WA', '+6282282516921'); // Nomor WA admin untuk ditampilkan ke user

// ── Header CORS & Content-Type ───────────────────────────────
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, X-Requested-With');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// ── Session ──────────────────────────────────────────────────
session_start();

// ── Koneksi Database ─────────────────────────────────────────
$dbPath = __DIR__ . '/database.sqlite';

if (!file_exists($dbPath)) {
    jsonError(503, 'Database belum diinisialisasi. Jalankan init_db.php terlebih dahulu.');
}

try {
    $pdo = new PDO('sqlite:' . $dbPath);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->exec("PRAGMA journal_mode=WAL");
} catch (PDOException $e) {
    jsonError(500, 'Koneksi database gagal: ' . $e->getMessage());
}

// ── Migrasi: Tambah kolom baru jika belum ada ───────────────
migrasiDatabase($pdo);

// ── Router ───────────────────────────────────────────────────
$action = $_GET['action'] ?? $_POST['action'] ?? '';
$method = $_SERVER['REQUEST_METHOD'];

// Baca body JSON jika ada (hanya untuk non-multipart)
$body = [];
if ($method === 'POST') {
    $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
    if (strpos($contentType, 'application/json') !== false) {
        $raw = file_get_contents('php://input');
        if ($raw) {
            $body = json_decode($raw, true) ?? [];
        }
    } else {
        // multipart/form-data atau application/x-www-form-urlencoded
        $body = $_POST;
    }
}

switch ($action) {

    // ── GET: Ambil semua produk ──────────────────────────────
    case 'get_products':
        header('Content-Type: application/json; charset=UTF-8');
        requireMethod('GET');
        getProducts();
        break;

    // ── GET: Cek status login ────────────────────────────────
    case 'check_auth':
        header('Content-Type: application/json; charset=UTF-8');
        requireMethod('GET');
        checkAuth();
        break;

    // ── GET: Info kontak admin ───────────────────────────────
    case 'get_admin_contact':
        header('Content-Type: application/json; charset=UTF-8');
        requireMethod('GET');
        jsonSuccess(['wa' => ADMIN_WA]);
        break;

    // ── POST: Login admin ────────────────────────────────────
    case 'login':
        header('Content-Type: application/json; charset=UTF-8');
        requireMethod('POST');
        loginAdmin($body);
        break;

    // ── POST: Logout admin ───────────────────────────────────
    case 'logout':
        header('Content-Type: application/json; charset=UTF-8');
        requireMethod('POST');
        logoutAdmin();
        break;

    // ── POST: Tambah produk (admin only) ─────────────────────
    case 'add_product':
        header('Content-Type: application/json; charset=UTF-8');
        requireMethod('POST');
        requireAdmin();
        addProduct($body);
        break;

    // ── POST: Edit produk (admin only) ───────────────────────
    case 'edit_product':
        header('Content-Type: application/json; charset=UTF-8');
        requireMethod('POST');
        requireAdmin();
        editProduct($body);
        break;

    // ── POST: Hapus produk (admin only) ──────────────────────
    case 'delete_product':
        header('Content-Type: application/json; charset=UTF-8');
        requireMethod('POST');
        requireAdmin();
        deleteProduct($body);
        break;

    // ── POST: Upload gambar produk (admin only) ───────────────
    case 'upload_image':
        header('Content-Type: application/json; charset=UTF-8');
        requireMethod('POST');
        requireAdmin();
        uploadGambar();
        break;

    // ── GET: Ambil semua kategori ────────────────────────────
    case 'get_categories':
        header('Content-Type: application/json; charset=UTF-8');
        requireMethod('GET');
        getCategories();
        break;

    // ── POST: Tambah kategori (admin only) ───────────────────
    case 'add_category':
        header('Content-Type: application/json; charset=UTF-8');
        requireMethod('POST');
        requireAdmin();
        addCategory($body);
        break;

    // ── POST: Hapus kategori (admin only) ────────────────────
    case 'delete_category':
        header('Content-Type: application/json; charset=UTF-8');
        requireMethod('POST');
        requireAdmin();
        deleteCategory($body);
        break;

    // ── POST: Edit kategori (admin only) ─────────────────────
    case 'edit_category':
        header('Content-Type: application/json; charset=UTF-8');
        requireMethod('POST');
        requireAdmin();
        editCategory($body);
        break;

    default:
        header('Content-Type: application/json; charset=UTF-8');
        jsonError(400, 'Action tidak dikenal: ' . htmlspecialchars($action));
}

// ════════════════════════════════════════════════════════════
//  MIGRASI DATABASE
// ════════════════════════════════════════════════════════════

function migrasiDatabase(PDO $pdo): void
{
    // Tambah kolom maps_url jika belum ada
    try {
        $cols = $pdo->query("PRAGMA table_info(products)")->fetchAll(PDO::FETCH_COLUMN, 1);
        if (!in_array('maps_url', $cols)) {
            $pdo->exec("ALTER TABLE products ADD COLUMN maps_url TEXT DEFAULT ''");
        }
    } catch (Exception $e) {
        // Abaikan jika tabel belum ada (akan dibuat oleh init_db.php)
    }

    // Buat tabel categories jika belum ada
    try {
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS categories (
                id   INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL UNIQUE
            )
        ");

        // Isi kategori awal dari produk yang sudah ada jika tabel kosong
        $count = $pdo->query("SELECT COUNT(*) FROM categories")->fetchColumn();
        if ($count == 0) {
            $cats = $pdo->query("SELECT DISTINCT category FROM products WHERE category != '' ORDER BY category ASC")->fetchAll(PDO::FETCH_COLUMN);
            $insKat = $pdo->prepare("INSERT OR IGNORE INTO categories (name) VALUES (?)");
            foreach ($cats as $cat) {
                if ($cat)
                    $insKat->execute([$cat]);
            }
            // Pastikan kategori default tersedia
            $defaultCats = ['Camilan', 'Makanan Tradisional', 'Minuman', 'Kerajinan'];
            foreach ($defaultCats as $dc) {
                $insKat->execute([$dc]);
            }
        }
    } catch (Exception $e) {
        // Abaikan error
    }
}

// ════════════════════════════════════════════════════════════
//  FUNGSI-FUNGSI
// ════════════════════════════════════════════════════════════

/**
 * GET: Ambil semua produk dengan filter & sort opsional
 */
function getProducts()
{
    global $pdo;

    $category = $_GET['category'] ?? '';
    $search = $_GET['search'] ?? '';
    $sort = $_GET['sort'] ?? 'default';

    $sql = "SELECT * FROM products WHERE 1=1";
    $params = [];

    if ($category !== '') {
        $sql .= " AND category = :category";
        $params[':category'] = $category;
    }
    if ($search !== '') {
        $sql .= " AND (name LIKE :search OR description LIKE :search2 OR seller LIKE :search3)";
        $params[':search'] = "%{$search}%";
        $params[':search2'] = "%{$search}%";
        $params[':search3'] = "%{$search}%";
    }

    switch ($sort) {
        case 'harga-asc':
            $sql .= " ORDER BY price ASC";
            break;
        case 'harga-desc':
            $sql .= " ORDER BY price DESC";
            break;
        case 'nama':
            $sql .= " ORDER BY name ASC";
            break;
        default:
            $sql .= " ORDER BY id ASC";
            break;
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $products = $stmt->fetchAll();

    // Ambil kategori dari tabel categories
    try {
        $cats = $pdo->query("SELECT name FROM categories ORDER BY name ASC")->fetchAll(PDO::FETCH_COLUMN);
    } catch (Exception $e) {
        // Fallback ke kategori dari produk jika tabel belum ada
        $cats = $pdo->query("SELECT DISTINCT category FROM products ORDER BY category ASC")->fetchAll(PDO::FETCH_COLUMN);
    }

    jsonSuccess([
        'products' => $products,
        'categories' => $cats,
        'total' => count($products),
    ]);
}

/**
 * GET: Cek status login
 */
function checkAuth()
{
    $isAdmin = isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true;
    jsonSuccess([
        'is_admin' => $isAdmin,
        'admin_wa' => ADMIN_WA,
    ]);
}

/**
 * POST: Login admin
 */
function loginAdmin(array $body)
{
    $username = trim($body['username'] ?? '');
    $password = trim($body['password'] ?? '');

    if ($username === ADMIN_USERNAME && $password === ADMIN_PASSWORD) {
        $_SESSION['is_admin'] = true;
        $_SESSION['admin_login'] = time();
        jsonSuccess(['is_admin' => true, 'message' => 'Login berhasil!']);
    } else {
        jsonError(401, 'Username atau password salah.');
    }
}

/**
 * POST: Logout admin
 */
function logoutAdmin()
{
    $_SESSION = [];
    session_destroy();
    jsonSuccess(['is_admin' => false, 'message' => 'Logout berhasil.']);
}

/**
 * POST: Tambah produk baru
 */
function addProduct(array $body)
{
    global $pdo;

    // Proses upload gambar jika ada file
    $imageUrl = handleImageUpload($body['image_url'] ?? '');

    $data = validateProductData($body, $imageUrl);

    $stmt = $pdo->prepare("
        INSERT INTO products (name, category, price, description, seller, location, image_url, whatsapp_link, maps_url)
        VALUES (:name, :category, :price, :description, :seller, :location, :image_url, :whatsapp_link, :maps_url)
    ");
    $stmt->execute($data);
    $newId = $pdo->lastInsertId();

    $product = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $product->execute([$newId]);

    jsonSuccess([
        'message' => 'Produk berhasil ditambahkan!',
        'product' => $product->fetch(),
    ], 201);
}

/**
 * POST: Edit produk
 */
function editProduct(array $body)
{
    global $pdo;

    $id = intval($body['id'] ?? 0);
    if ($id <= 0)
        jsonError(400, 'ID produk tidak valid.');

    // Cek produk ada & ambil image_url lama
    $check = $pdo->prepare("SELECT id, image_url FROM products WHERE id = ?");
    $check->execute([$id]);
    $existing = $check->fetch();
    if (!$existing)
        jsonError(404, 'Produk tidak ditemukan.');

    // Jika admin sengaja menghapus gambar (flag image_deleted=1) tanpa upload baru
    $imageDeleted = (isset($body['image_deleted']) && intval($body['image_deleted']) === 1);

    if ($imageDeleted && empty($_FILES['gambar']['name'])) {
        // Hapus file gambar lokal jika ada
        if (!empty($existing['image_url']) && strpos($existing['image_url'], 'assets/') === 0) {
            $filePath = __DIR__ . '/' . $existing['image_url'];
            if (file_exists($filePath)) {
                @unlink($filePath);
            }
        }
        $imageUrl = ''; // Kosongkan image_url di database
    } else {
        // Proses upload gambar baru jika ada, jika tidak pakai yang lama
        $imageUrl = handleImageUpload($body['image_url'] ?? '', $existing['image_url']);
    }

    $data = validateProductData($body, $imageUrl);
    $data[':id'] = $id;

    $stmt = $pdo->prepare("
        UPDATE products SET
            name           = :name,
            category       = :category,
            price          = :price,
            description    = :description,
            seller         = :seller,
            location       = :location,
            image_url      = :image_url,
            whatsapp_link  = :whatsapp_link,
            maps_url       = :maps_url
        WHERE id = :id
    ");
    $stmt->execute($data);

    $product = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $product->execute([$id]);

    jsonSuccess([
        'message' => 'Produk berhasil diperbarui!',
        'product' => $product->fetch(),
    ]);
}

/**
 * POST: Hapus produk
 */
function deleteProduct(array $body)
{
    global $pdo;

    $id = intval($body['id'] ?? 0);
    if ($id <= 0)
        jsonError(400, 'ID produk tidak valid.');

    $check = $pdo->prepare("SELECT id, image_url FROM products WHERE id = ?");
    $check->execute([$id]);
    $product = $check->fetch();
    if (!$product)
        jsonError(404, 'Produk tidak ditemukan.');

    // Hapus file gambar lokal jika ada
    if (!empty($product['image_url']) && strpos($product['image_url'], 'assets/') === 0) {
        $filePath = __DIR__ . '/' . $product['image_url'];
        if (file_exists($filePath)) {
            @unlink($filePath);
        }
    }

    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);

    jsonSuccess(['message' => 'Produk berhasil dihapus!', 'deleted_id' => $id]);
}

/**
 * GET: Ambil semua kategori
 */
function getCategories()
{
    global $pdo;
    $cats = $pdo->query("SELECT id, name FROM categories ORDER BY name ASC")->fetchAll();
    jsonSuccess(['categories' => $cats]);
}

/**
 * POST: Tambah kategori baru
 */
function addCategory(array $body)
{
    global $pdo;
    $name = trim($body['name'] ?? '');
    if ($name === '')
        jsonError(422, 'Nama kategori tidak boleh kosong.');

    try {
        $stmt = $pdo->prepare("INSERT INTO categories (name) VALUES (?)");
        $stmt->execute([$name]);
        $newId = $pdo->lastInsertId();
        jsonSuccess([
            'message' => 'Kategori berhasil ditambahkan!',
            'category' => ['id' => $newId, 'name' => $name],
        ], 201);
    } catch (PDOException $e) {
        // UNIQUE constraint
        jsonError(409, 'Kategori "' . htmlspecialchars($name) . '" sudah ada.');
    }
}

/**
 * POST: Hapus kategori
 */
function deleteCategory(array $body)
{
    global $pdo;
    $id = intval($body['id'] ?? 0);
    if ($id <= 0)
        jsonError(400, 'ID kategori tidak valid.');

    $check = $pdo->prepare("SELECT id, name FROM categories WHERE id = ?");
    $check->execute([$id]);
    $cat = $check->fetch();
    if (!$cat)
        jsonError(404, 'Kategori tidak ditemukan.');

    $stmt = $pdo->prepare("DELETE FROM categories WHERE id = ?");
    $stmt->execute([$id]);
    jsonSuccess(['message' => 'Kategori "' . $cat['name'] . '" berhasil dihapus!', 'deleted_id' => $id]);

}

/**
 * POST: Edit kategori
 */
function editCategory(array $body)
{
    global $pdo;
    $id   = intval($body['id'] ?? 0);
    $name = trim($body['name'] ?? '');

    if ($id <= 0)
        jsonError(400, 'ID kategori tidak valid.');
    if ($name === '')
        jsonError(422, 'Nama kategori tidak boleh kosong.');

    $check = $pdo->prepare("SELECT id FROM categories WHERE id = ?");
    $check->execute([$id]);
    if (!$check->fetch())
        jsonError(404, 'Kategori tidak ditemukan.');

    try {
        $stmt = $pdo->prepare("UPDATE categories SET name = ? WHERE id = ?");
        $stmt->execute([$name, $id]);
        jsonSuccess([
            'message'  => 'Kategori berhasil diperbarui!',
            'category' => ['id' => $id, 'name' => $name],
        ]);
    } catch (PDOException $e) {
        jsonError(409, 'Kategori "' . htmlspecialchars($name) . '" sudah ada.');
    }
}

/**
 * POST: Upload gambar (standalone endpoint)
 */
function uploadGambar()
{
    if (empty($_FILES['image'])) {
        jsonError(400, 'Tidak ada file yang diupload.');
    }

    $result = prosesUploadFile($_FILES['image']);
    jsonSuccess(['image_url' => $result]);
}

// ════════════════════════════════════════════════════════════
//  HELPER FUNCTIONS
// ════════════════════════════════════════════════════════════

/**
 * Handle image upload dari $_FILES atau kembalikan URL lama/baru
 */
function handleImageUpload(string $existingUrl = '', string $fallback = ''): string
{
    // Jika ada file yang diupload
    if (!empty($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
        return prosesUploadFile($_FILES['gambar']);
    }

    // Jika ada URL yang diberikan (dari input)
    if (!empty($existingUrl)) {
        return $existingUrl;
    }

    // Kembalikan URL lama
    return $fallback;
}

/**
 * Proses upload file gambar ke assets/products/
 */
function prosesUploadFile(array $file): string
{
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $maxSize = 5 * 1024 * 1024; // 5MB

    // Validasi tipe
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    if (!in_array($mimeType, $allowedTypes)) {
        jsonError(422, 'Format gambar tidak didukung. Gunakan JPG, PNG, GIF, atau WebP.');
    }

    // Validasi ukuran
    if ($file['size'] > $maxSize) {
        jsonError(422, 'Ukuran gambar terlalu besar. Maksimal 5MB.');
    }

    // Buat folder jika belum ada
    $uploadDir = __DIR__ . '/assets/products/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    // Generate nama file unik
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION) ?: 'jpg';
    $fileName = uniqid('prod_', true) . '.' . strtolower($ext);
    $destPath = $uploadDir . $fileName;

    if (!move_uploaded_file($file['tmp_name'], $destPath)) {
        jsonError(500, 'Gagal menyimpan file gambar.');
    }

    return 'assets/products/' . $fileName;
}

/**
 * Normalisasi nomor WhatsApp ke format internasional tanpa +
 * Contoh: 08123456789 → 628123456789
 *         +6281234567890 → 6281234567890
 *         6281234567890 → 6281234567890
 */
function normalisasiWA(string $wa): string
{
    // Hapus semua karakter non-digit
    $wa = preg_replace('/\D/', '', $wa);

    if (strlen($wa) === 0)
        return '';

    // Jika diawali 0 → ganti dengan 62
    if (substr($wa, 0, 1) === '0') {
        $wa = '62' . substr($wa, 1);
    }

    // Jika belum diawali 62, tambahkan
    if (substr($wa, 0, 2) !== '62') {
        $wa = '62' . $wa;
    }

    return $wa;
}

function validateProductData(array $body, string $imageUrl = ''): array
{
    $name = trim($body['name'] ?? '');
    $category = trim($body['category'] ?? '');
    $price = intval($body['price'] ?? 0);
    $desc = trim($body['description'] ?? '');
    $seller = trim($body['seller'] ?? '');
    $location = trim($body['location'] ?? '');
    $wa = normalisasiWA(trim($body['whatsapp_link'] ?? ''));
    $mapsUrl = trim($body['maps_url'] ?? '');

    $errors = [];
    if ($name === '')
        $errors[] = 'Nama produk wajib diisi.';
    if ($category === '')
        $errors[] = 'Kategori wajib diisi.';
    if ($price <= 0)
        $errors[] = 'Harga harus lebih dari 0.';
    if ($seller === '')
        $errors[] = 'Nama penjual wajib diisi.';
    if ($wa === '')
        $errors[] = 'Nomor WhatsApp wajib diisi.';

    if (!empty($errors))
        jsonError(422, implode(' ', $errors));

    return [
        ':name' => $name,
        ':category' => $category,
        ':price' => $price,
        ':description' => $desc,
        ':seller' => $seller,
        ':location' => $location,
        ':image_url' => $imageUrl,
        ':whatsapp_link' => $wa,
        ':maps_url' => $mapsUrl,
    ];
}

function requireMethod(string $method): void
{
    if ($_SERVER['REQUEST_METHOD'] !== $method) {
        jsonError(405, "Method tidak diizinkan. Gunakan {$method}.");
    }
}

function requireAdmin(): void
{
    if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
        jsonError(403, 'Akses ditolak. Silakan login sebagai admin terlebih dahulu.');
    }
}

function jsonSuccess(array $data, int $code = 200): void
{
    http_response_code($code);
    echo json_encode(['success' => true, 'data' => $data], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

function jsonError(int $code, string $message): void
{
    http_response_code($code);
    echo json_encode(['success' => false, 'message' => $message], JSON_UNESCAPED_UNICODE);
    exit;
}
