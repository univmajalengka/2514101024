<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/koneksi.php';

$action = $_GET['action'] ?? '';
$method = $_SERVER['REQUEST_METHOD'];

const PW_SALT = 'gamehunt_salt_2026:';

function readJsonBody() {
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true);
    return is_array($data) ? $data : [];
}

function respond($data, $code = 200) {
    http_response_code($code);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function currentUser() {
    if (isset($_SESSION['user']) && is_array($_SESSION['user'])) {
        return $_SESSION['user'];
    }
    return [
        'username' => 'guest',
        'name' => 'Pengunjung (Guest)',
        'role' => 'guest'
    ];
}

function requireAdmin() {
    $u = currentUser();
    if (($u['role'] ?? 'guest') !== 'admin') {
        respond(['ok' => false, 'error' => 'Akses ditolak. Silakan login sebagai Admin terlebih dahulu.'], 403);
    }
}

try {
    // A. CEK STATUS LOGIN
    if ($action === 'auth_status' && $method === 'GET') {
        respond(['ok' => true, 'user' => currentUser()]);
    }

    // B. LOGIN ADMIN
    if ($action === 'login' && $method === 'POST') {
        $b = readJsonBody();
        $username = trim($b['username'] ?? '');
        $password = (string)($b['password'] ?? '');

        if (!$username || !$password) {
            respond(['ok' => false, 'error' => 'Username dan password wajib diisi.'], 400);
        }

        $stmt = $conn->prepare("SELECT id, username, password_hash, nama_lengkap, role FROM users WHERE username = ? LIMIT 1");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        $res = $stmt->get_result();
        $row = $res->fetch_assoc();

        if (!$row || $row['role'] !== 'admin') {
            respond(['ok' => false, 'error' => 'Akun admin tidak ditemukan.'], 401);
        }

        $storedHash = $row['password_hash'];
        $computedSha = hash('sha256', PW_SALT . $password);
        $valid = hash_equals($storedHash, $computedSha) || password_verify($password, $storedHash);

        if (!$valid) {
            respond(['ok' => false, 'error' => 'Password salah.'], 401);
        }

        $_SESSION['user'] = [
            'username' => $row['username'],
            'name' => $row['nama_lengkap'],
            'role' => 'admin'
        ];
        respond(['ok' => true, 'user' => $_SESSION['user']]);
    }

    // C. MASUK / KEMBALI SEBAGAI GUEST
    if ($action === 'login_guest' && $method === 'POST') {
        $_SESSION['user'] = [
            'username' => 'guest',
            'name' => 'Pengunjung (Guest)',
            'role' => 'guest'
        ];
        respond(['ok' => true, 'user' => $_SESSION['user']]);
    }

    // D. LOGOUT
    if ($action === 'logout' && $method === 'POST') {
        unset($_SESSION['user']);
        respond(['ok' => true, 'user' => currentUser()]);
    }

    // 1. AMBIL DATA (KATALOG PUBLIK; TABEL PESANAN HANYA UNTUK ADMIN)
    if ($action === 'bootstrap' && $method === 'GET') {
        $user = currentUser();
        $isAdmin = ($user['role'] === 'admin');

        $consoles = [];
        $resZ = $conn->query("SELECT * FROM zona_konsol ORDER BY FIELD(id, 'con-ps3','con-ps4pro','con-ps5-semi','con-vvip','con-ultimate'), id");
        while ($row = $resZ->fetch_assoc()) {
            $consoles[$row['id']] = [
                'id' => $row['id'],
                'name' => $row['nama_konsol'],
                'tier' => $row['tier'],
                'display' => $row['layar'],
                'badgeColor' => $row['badge_color'],
                'image' => $row['image_url'],
                'bookingMode' => $row['booking_mode'],
                'features' => array_filter(array_map('trim', explode(',', $row['fasilitas']))),
                'packages' => []
            ];
        }

        $resP = $conn->query("SELECT * FROM paket_konsol ORDER BY zona_id, durasi_jam ASC");
        while ($row = $resP->fetch_assoc()) {
            if (isset($consoles[$row['zona_id']])) {
                $consoles[$row['zona_id']]['packages'][] = [
                    'id' => (int)$row['id'],
                    'hours' => (int)$row['durasi_jam'],
                    'price' => (int)$row['harga'],
                    'normalPrice' => (int)$row['harga_normal'],
                    'bonus' => $row['bonus'] ?? ''
                ];
            }
        }

        $menu = [];
        $resM = $conn->query("SELECT * FROM menu_items ORDER BY id ASC");
        while ($row = $resM->fetch_assoc()) {
            $menu[] = [
                'id' => (int)$row['id'],
                'name' => $row['nama_menu'],
                'category' => $row['kategori'],
                'price' => (int)$row['harga'],
                'desc' => $row['deskripsi'] ?? '',
                'favorite' => (bool)$row['is_favorit']
            ];
        }

        $orders = [];
        if ($isAdmin) {
            $resO = $conn->query("SELECT * FROM pesanan ORDER BY created_at DESC");
            while ($row = $resO->fetch_assoc()) {
                $orders[$row['id']] = [
                    'id' => $row['id'],
                    'createdAt' => $row['created_at'],
                    'customerName' => $row['nama_pelanggan'],
                    'customerPhone' => $row['no_whatsapp'],
                    'orderType' => $row['tipe_pesanan'],
                    'bookingDate' => $row['tanggal_booking'],
                    'bookingTime' => $row['jam_booking'],
                    'paymentMethod' => $row['metode_bayar'],
                    'status' => $row['status'],
                    'total' => (int)$row['total'],
                    'note' => $row['catatan'] ?? '',
                    'items' => []
                ];
            }

            $resD = $conn->query("SELECT * FROM detail_pesanan ORDER BY id ASC");
            while ($row = $resD->fetch_assoc()) {
                if (isset($orders[$row['pesanan_id']])) {
                    $orders[$row['pesanan_id']]['items'][] = [
                        'type' => $row['jenis'],
                        'refId' => $row['ref_id'],
                        'title' => $row['nama_item'],
                        'subtitle' => $row['keterangan'] ?? '',
                        'qty' => (int)$row['qty'],
                        'price' => (int)$row['harga_satuan']
                    ];
                }
            }
        }

        respond([
            'ok' => true,
            'user' => $user,
            'consoles' => array_values($consoles),
            'menu' => $menu,
            'orders' => array_values($orders)
        ]);
    }

    // 2. SIMPAN PESANAN BARU (DIIZINKAN UNTUK GUEST & ADMIN)
    if ($action === 'create_order' && $method === 'POST') {
        $b = readJsonBody();
        $items = $b['items'] ?? [];
        if (empty($b['customerName']) || empty($b['customerPhone']) || empty($items)) {
            respond(['ok' => false, 'error' => 'Data pelanggan dan keranjang wajib diisi.'], 400);
        }

        $orderId = 'GH-' . substr((string)(int)(microtime(true) * 1000), -6);
        $customerName = trim($b['customerName']);
        $customerPhone = trim($b['customerPhone']);
        $orderType = trim($b['orderType'] ?? 'Main di Tempat');
        $bookingDate = ($orderType === 'Takeaway') ? '-' : trim($b['bookingDate'] ?? '-');
        $bookingTime = ($orderType === 'Takeaway') ? '-' : trim($b['bookingTime'] ?? '-');
        $paymentMethod = trim($b['paymentMethod'] ?? 'Bayar di Kasir');
        $note = trim($b['note'] ?? '');

        $total = 0;
        foreach ($items as $item) {
            $qty = max(1, (int)($item['qty'] ?? 1));
            $price = max(0, (int)($item['price'] ?? 0));
            $total += $qty * $price;
        }

        $conn->begin_transaction();

        $stmt = $conn->prepare("INSERT INTO pesanan (id, nama_pelanggan, no_whatsapp, tipe_pesanan, tanggal_booking, jam_booking, metode_bayar, status, total, catatan) VALUES (?, ?, ?, ?, ?, ?, ?, 'Menunggu', ?, ?)");
        $stmt->bind_param('sssssssis', $orderId, $customerName, $customerPhone, $orderType, $bookingDate, $bookingTime, $paymentMethod, $total, $note);
        $stmt->execute();

        $stmtD = $conn->prepare("INSERT INTO detail_pesanan (pesanan_id, jenis, ref_id, nama_item, keterangan, qty, harga_satuan, subtotal) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        foreach ($items as $item) {
            $jenis = ($item['type'] === 'rental') ? 'rental' : 'food';
            $refId = (string)($item['refId'] ?? '');
            $title = (string)($item['title'] ?? '');
            $sub = (string)($item['subtitle'] ?? '');
            $qty = max(1, (int)($item['qty'] ?? 1));
            $price = max(0, (int)($item['price'] ?? 0));
            $subtotal = $qty * $price;
            $stmtD->bind_param('sssssiii', $orderId, $jenis, $refId, $title, $sub, $qty, $price, $subtotal);
            $stmtD->execute();
        }

        $conn->commit();
        respond(['ok' => true, 'id' => $orderId, 'total' => $total]);
    }

    // 3. UBAH STATUS PESANAN (KHUSUS ADMIN)
    if ($action === 'update_order_status' && $method === 'POST') {
        requireAdmin();
        $b = readJsonBody();
        $id = trim($b['id'] ?? '');
        $status = trim($b['status'] ?? '');
        $allowed = ['Menunggu', 'Diproses', 'Selesai', 'Dibatalkan'];
        if (!$id || !in_array($status, $allowed, true)) {
            respond(['ok' => false, 'error' => 'ID atau status tidak valid.'], 400);
        }
        $stmt = $conn->prepare("UPDATE pesanan SET status = ? WHERE id = ?");
        $stmt->bind_param('ss', $status, $id);
        $stmt->execute();
        respond(['ok' => true]);
    }

    // 4. HAPUS PESANAN (KHUSUS ADMIN)
    if ($action === 'delete_order' && $method === 'POST') {
        requireAdmin();
        $b = readJsonBody();
        $id = trim($b['id'] ?? '');
        if (!$id) respond(['ok' => false, 'error' => 'ID wajib diisi.'], 400);
        $stmt = $conn->prepare("DELETE FROM pesanan WHERE id = ?");
        $stmt->bind_param('s', $id);
        $stmt->execute();
        respond(['ok' => true]);
    }

    // 5. TAMBAH MENU BARU (KHUSUS ADMIN)
    if ($action === 'add_menu' && $method === 'POST') {
        requireAdmin();
        $b = readJsonBody();
        $name = trim($b['name'] ?? '');
        $category = trim($b['category'] ?? 'Snacks');
        $price = (int)($b['price'] ?? 0);
        $desc = trim($b['desc'] ?? '');
        $fav = !empty($b['favorite']) ? 1 : 0;

        if (!$name || $price <= 0) {
            respond(['ok' => false, 'error' => 'Nama menu dan harga valid wajib diisi.'], 400);
        }
        $stmt = $conn->prepare("INSERT INTO menu_items (nama_menu, kategori, harga, deskripsi, is_favorit) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param('ssisi', $name, $category, $price, $desc, $fav);
        $stmt->execute();
        respond(['ok' => true, 'id' => $conn->insert_id]);
    }

    // 6. HAPUS MENU (KHUSUS ADMIN)
    if ($action === 'delete_menu' && $method === 'POST') {
        requireAdmin();
        $b = readJsonBody();
        $id = (int)($b['id'] ?? 0);
        if ($id <= 0) respond(['ok' => false, 'error' => 'ID menu tidak valid.'], 400);
        $stmt = $conn->prepare("DELETE FROM menu_items WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        respond(['ok' => true]);
    }

    respond(['ok' => false, 'error' => 'Aksi API tidak ditemukan.'], 404);
} catch (Throwable $e) {
    if ($conn->errno) {
        @$conn->rollback();
    }
    respond(['ok' => false, 'error' => $e->getMessage()], 500);
}
