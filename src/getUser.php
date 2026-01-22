<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

include 'index.php'; // koneksi database

$method = $_SERVER['REQUEST_METHOD'];
$response = [];

// === 1️⃣ GET: Ambil semua user ===
if ($method == 'GET') {
    $result = $con->query("SELECT id, username, nama_lengkap, tgl_lahir, alamat FROM users ORDER BY id DESC");
    $users = [];
    while ($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
    $response['isSuccess'] = true;
    $response['data'] = $users;
}

// === 2️⃣ POST: Tambah user baru ===
elseif ($method == 'POST') {
    $input = json_decode(file_get_contents("php://input"), true);
    $username = $input['username'] ?? '';
    $password = $input['password'] ?? '';
    $nama_lengkap = $input['nama_lengkap'] ?? '';
    $tgl_lahir = $input['tgl_lahir'] ?? '';
    $alamat = $input['alamat'] ?? '';

    if ($username && $password && $nama_lengkap && $tgl_lahir && $alamat) {
        // Cek username
        $stmt = $con->prepare("SELECT id FROM users WHERE username=?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res->num_rows > 0) {
            $response = ["isSuccess" => false, "message" => "Username sudah digunakan"];
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $con->prepare("INSERT INTO users (username, password, nama_lengkap, tgl_lahir, alamat) VALUES (?,?,?,?,?)");
            $stmt->bind_param("sssss", $username, $hashed, $nama_lengkap, $tgl_lahir, $alamat);
            if ($stmt->execute()) {
                $response = ["isSuccess" => true, "message" => "User berhasil ditambahkan"];
            } else {
                $response = ["isSuccess" => false, "message" => "Gagal menambahkan user: " . $stmt->error];
            }
        }
    } else {
        $response = ["isSuccess" => false, "message" => "Semua data wajib diisi"];
    }
}

// === 3️⃣ PUT: Edit data user ===
elseif ($method == 'PUT') {
    $input = json_decode(file_get_contents("php://input"), true);
    $id = $input['id'] ?? 0;
    $nama_lengkap = $input['nama_lengkap'] ?? '';
    $tgl_lahir = $input['tgl_lahir'] ?? '';
    $alamat = $input['alamat'] ?? '';

    if ($id && $nama_lengkap && $tgl_lahir && $alamat) {
        $stmt = $con->prepare("UPDATE users SET nama_lengkap=?, tgl_lahir=?, alamat=? WHERE id=?");
        $stmt->bind_param("sssi", $nama_lengkap, $tgl_lahir, $alamat, $id);
        if ($stmt->execute()) {
            $response = ["isSuccess" => true, "message" => "User berhasil diperbarui"];
        } else {
            $response = ["isSuccess" => false, "message" => "Gagal update user"];
        }
    } else {
        $response = ["isSuccess" => false, "message" => "Data tidak lengkap untuk update"];
    }
}

// === 4️⃣ DELETE: Hapus user ===
elseif ($method == 'DELETE') {
    $input = json_decode(file_get_contents("php://input"), true);
    $id = $input['id'] ?? 0;

    if ($id) {
        $stmt = $con->prepare("DELETE FROM users WHERE id=?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            $response = ["isSuccess" => true, "message" => "User berhasil dihapus"];
        } else {
            $response = ["isSuccess" => false, "message" => "Gagal hapus user"];
        }
    } else {
        $response = ["isSuccess" => false, "message" => "ID user tidak ditemukan"];
    }
}

echo json_encode($response);
?>
