<?php
/**
 * ================================================
 *  UMKM Desa Rejomulyo – REST API Backend
 * ================================================
 *  Endpoint: api.php?action=<nama_aksi>
 *
 *  GET  : get_products, check_auth
 *  POST : login, logout, add_product, edit_product,
 *         delete_product
 * ================================================
 */

// ── Konfigurasi Admin (hard-coded) ──────────────────────────
define('ADMIN_USERNAME', 'admin');
define('ADMIN_PASSWORD', 'rejomulyo2024');
define('ADMIN_WA',       '6281234567890'); // Nomor WA admin untuk ditampilkan ke user

// ── Header CORS & Content-Type ───────────────────────────────
header('Content-Type: application/json; charset=UTF-8');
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
    $pdo->setAttribute(PDO::ATTR_ERRMODE,               PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,    PDO::FETCH_ASSOC);
    $pdo->exec("PRAGMA journal_mode=WAL");
} catch (PDOException $e) {
    jsonError(500, 'Koneksi database gagal: ' . $e->getMessage());
}

// ── Router ───────────────────────────────────────────────────
$action = $_GET['action'] ?? $_POST['action'] ?? '';
$method = $_SERVER['REQUEST_METHOD'];

// Baca body JSON jika ada
$body = [];
if ($method === 'POST') {
    $raw = file_get_contents('php://input');
    if ($raw) {
        $body = json_decode($raw, true) ?? [];
    }
    // Fallback ke $_POST
    if (empty($body)) {
        $body = $_POST;
    }
}

switch ($action) {

    // ── GET: Ambil semua produk ──────────────────────────────
    case 'get_products':
        requireMethod('GET');
        getProducts();
        break;

    // ── GET: Cek status login ────────────────────────────────
    case 'check_auth':
        requireMethod('GET');
        checkAuth();
        break;

    // ── GET: Info kontak admin ───────────────────────────────
    case 'get_admin_contact':
        requireMethod('GET');
        jsonSuccess(['wa' => ADMIN_WA]);
        break;

    // ── POST: Login admin ────────────────────────────────────
    case 'login':
        requireMethod('POST');
        loginAdmin($body);
        break;

    // ── POST: Logout admin ───────────────────────────────────
    case 'logout':
        requireMethod('POST');
        logoutAdmin();
        break;

    // ── POST: Tambah produk (admin only) ─────────────────────
    case 'add_product':
        requireMethod('POST');
        requireAdmin();
        addProduct($body);
        break;

    // ── POST: Edit produk (admin only) ───────────────────────
    case 'edit_product':
        requireMethod('POST');
        requireAdmin();
        editProduct($body);
        break;

    // ── POST: Hapus produk (admin only) ──────────────────────
    case 'delete_product':
        requireMethod('POST');
        requireAdmin();
        deleteProduct($body);
        break;

    default:
        jsonError(400, 'Action tidak dikenal: ' . htmlspecialchars($action));
}

// ════════════════════════════════════════════════════════════
//  FUNGSI-FUNGSI
// ════════════════════════════════════════════════════════════

/**
 * GET: Ambil semua produk dengan filter & sort opsional
 */
function getProducts() {
    global $pdo;

    $category = $_GET['category'] ?? '';
    $search   = $_GET['search']   ?? '';
    $sort     = $_GET['sort']     ?? 'default';

    $sql    = "SELECT * FROM products WHERE 1=1";
    $params = [];

    if ($category !== '') {
        $sql      .= " AND category = :category";
        $params[':category'] = $category;
    }
    if ($search !== '') {
        $sql      .= " AND (name LIKE :search OR description LIKE :search2 OR seller LIKE :search3)";
        $params[':search']  = "%{$search}%";
        $params[':search2'] = "%{$search}%";
        $params[':search3'] = "%{$search}%";
    }

    switch ($sort) {
        case 'harga-asc':  $sql .= " ORDER BY price ASC";  break;
        case 'harga-desc': $sql .= " ORDER BY price DESC"; break;
        case 'nama':       $sql .= " ORDER BY name ASC";   break;
        default:           $sql .= " ORDER BY id ASC";     break;
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $products = $stmt->fetchAll();

    // Ambil kategori unik untuk filter
    $cats = $pdo->query("SELECT DISTINCT category FROM products ORDER BY category ASC")->fetchAll(PDO::FETCH_COLUMN);

    jsonSuccess([
        'products'   => $products,
        'categories' => $cats,
        'total'      => count($products),
    ]);
}

/**
 * GET: Cek status login
 */
function checkAuth() {
    $isAdmin = isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true;
    jsonSuccess([
        'is_admin' => $isAdmin,
        'admin_wa' => ADMIN_WA,
    ]);
}

/**
 * POST: Login admin
 */
function loginAdmin(array $body) {
    $username = trim($body['username'] ?? '');
    $password = trim($body['password'] ?? '');

    if ($username === ADMIN_USERNAME && $password === ADMIN_PASSWORD) {
        $_SESSION['is_admin']    = true;
        $_SESSION['admin_login'] = time();
        jsonSuccess(['is_admin' => true, 'message' => 'Login berhasil!']);
    } else {
        jsonError(401, 'Username atau password salah.');
    }
}

/**
 * POST: Logout admin
 */
function logoutAdmin() {
    $_SESSION = [];
    session_destroy();
    jsonSuccess(['is_admin' => false, 'message' => 'Logout berhasil.']);
}

/**
 * POST: Tambah produk baru
 */
function addProduct(array $body) {
    global $pdo;

    $data = validateProductData($body);

    $stmt = $pdo->prepare("
        INSERT INTO products (name, category, price, description, seller, location, image_url, whatsapp_link)
        VALUES (:name, :category, :price, :description, :seller, :location, :image_url, :whatsapp_link)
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
function editProduct(array $body) {
    global $pdo;

    $id = intval($body['id'] ?? 0);
    if ($id <= 0) jsonError(400, 'ID produk tidak valid.');

    // Cek produk ada
    $check = $pdo->prepare("SELECT id FROM products WHERE id = ?");
    $check->execute([$id]);
    if (!$check->fetch()) jsonError(404, 'Produk tidak ditemukan.');

    $data       = validateProductData($body);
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
            whatsapp_link  = :whatsapp_link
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
function deleteProduct(array $body) {
    global $pdo;

    $id = intval($body['id'] ?? 0);
    if ($id <= 0) jsonError(400, 'ID produk tidak valid.');

    $check = $pdo->prepare("SELECT id FROM products WHERE id = ?");
    $check->execute([$id]);
    if (!$check->fetch()) jsonError(404, 'Produk tidak ditemukan.');

    $stmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
    $stmt->execute([$id]);

    jsonSuccess(['message' => 'Produk berhasil dihapus!', 'deleted_id' => $id]);
}

// ════════════════════════════════════════════════════════════
//  HELPER FUNCTIONS
// ════════════════════════════════════════════════════════════

function validateProductData(array $body): array {
    $name     = trim($body['name']          ?? '');
    $category = trim($body['category']      ?? '');
    $price    = intval($body['price']       ?? 0);
    $desc     = trim($body['description']   ?? '');
    $seller   = trim($body['seller']        ?? '');
    $location = trim($body['location']      ?? '');
    $imageUrl = trim($body['image_url']     ?? '');
    $wa       = trim($body['whatsapp_link'] ?? '');

    $errors = [];
    if ($name     === '') $errors[] = 'Nama produk wajib diisi.';
    if ($category === '') $errors[] = 'Kategori wajib diisi.';
    if ($price    <= 0)   $errors[] = 'Harga harus lebih dari 0.';
    if ($seller   === '') $errors[] = 'Nama penjual wajib diisi.';
    if ($wa       === '') $errors[] = 'Nomor WhatsApp wajib diisi.';

    if (!empty($errors)) jsonError(422, implode(' ', $errors));

    return [
        ':name'          => $name,
        ':category'      => $category,
        ':price'         => $price,
        ':description'   => $desc,
        ':seller'        => $seller,
        ':location'      => $location,
        ':image_url'     => $imageUrl,
        ':whatsapp_link' => $wa,
    ];
}

function requireMethod(string $method): void {
    if ($_SERVER['REQUEST_METHOD'] !== $method) {
        jsonError(405, "Method tidak diizinkan. Gunakan {$method}.");
    }
}

function requireAdmin(): void {
    if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
        jsonError(403, 'Akses ditolak. Silakan login sebagai admin terlebih dahulu.');
    }
}

function jsonSuccess(array $data, int $code = 200): void {
    http_response_code($code);
    echo json_encode(['success' => true, 'data' => $data], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

function jsonError(int $code, string $message): void {
    http_response_code($code);
    echo json_encode(['success' => false, 'message' => $message], JSON_UNESCAPED_UNICODE);
    exit;
}
