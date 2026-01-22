<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// Pastikan file 'index.php' berisi koneksi database ($con)
include 'index.php';

$method = $_SERVER['REQUEST_METHOD'];
$response = [];

// --- Handle OPTIONS request (untuk preflight CORS) ---
if ($method == 'OPTIONS') {
    http_response_code(200);
    exit();
}

// === 1️⃣ GET: Ambil semua pegawai ===
if ($method == 'GET') {
    // Menggunakan kolom 'id' sesuai definisi tabel
    $result = $con->query("SELECT id, name, position, phone, email, address, created_at, updated_at FROM pegawai ORDER BY id DESC");
    $pegawai = [];
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $pegawai[] = $row;
        }
        $response['isSuccess'] = true;
        $response['data'] = $pegawai;
    } else {
        $response = ["isSuccess" => false, "message" => "Gagal mengambil data: " . $con->error];
    }
}

// === 2️⃣ POST: Tambah pegawai baru ===
elseif ($method == 'POST') {
    $input = json_decode(file_get_contents("php://input"), true);
    // Menyesuaikan nama variabel input dengan kolom tabel Anda
    $name = $input['name'] ?? '';
    $position = $input['position'] ?? '';
    $phone = $input['phone'] ?? '';
    $email = $input['email'] ?? '';
    $address = $input['address'] ?? '';

    // Field wajib diisi: name, position, email, address (Diasumsikan phone tidak wajib)
    if ($name && $position && $email && $address) {
        // Tidak ada pengecekan unik NIP karena kolom NIP tidak ada. Jika 'email' harus unik, tambahkan cek di sini.

        // Menyiapkan query INSERT sesuai kolom tabel: name, position, phone, email, address
        $stmt = $con->prepare("INSERT INTO pegawai (name, position, phone, email, address) VALUES (?,?,?,?,?)");
        $stmt->bind_param("sssss", $name, $position, $phone, $email, $address);

        if ($stmt->execute()) {
            $response = ["isSuccess" => true, "message" => "Pegawai berhasil ditambahkan", "id" => $stmt->insert_id];
        } else {
            $response = ["isSuccess" => false, "message" => "Gagal menambahkan pegawai: " . $stmt->error];
        }
    } else {
        $response = ["isSuccess" => false, "message" => "Field wajib diisi: name, position, email, address"];
    }
}

// === 3️⃣ PUT: Update data pegawai ===
elseif ($method == 'PUT') {
    $input = json_decode(file_get_contents("php://input"), true);
    // Menggunakan 'id' sebagai Primary Key
    $id = $input['id'] ?? 0;
    $name = $input['name'] ?? '';
    $position = $input['position'] ?? '';
    $phone = $input['phone'] ?? '';
    $email = $input['email'] ?? '';
    $address = $input['address'] ?? '';
    // Perhatikan: created_at dan updated_at dihandle otomatis oleh MySQL

    if ($id && $name && $position && $email && $address) {
        // Menyiapkan query UPDATE sesuai kolom tabel
        $stmt = $con->prepare("UPDATE pegawai SET name=?, position=?, phone=?, email=?, address=? WHERE id=?");
        $stmt->bind_param("sssssi", $name, $position, $phone, $email, $address, $id);

        if ($stmt->execute()) {
            // Cek apakah ada baris yang benar-benar diupdate
            if ($stmt->affected_rows > 0) {
                $response = ["isSuccess" => true, "message" => "Pegawai berhasil diperbarui"];
            } else {
                $response = ["isSuccess" => false, "message" => "Tidak ada perubahan data atau ID pegawai tidak ditemukan"];
            }
        } else {
            $response = ["isSuccess" => false, "message" => "Gagal update pegawai: " . $stmt->error];
        }
    } else {
        $response = ["isSuccess" => false, "message" => "ID dan/atau data wajib tidak lengkap untuk update"];
    }
}

// === 4️⃣ DELETE: Hapus pegawai ===
elseif ($method == 'DELETE') {
    $input = json_decode(file_get_contents("php://input"), true);
    // Menggunakan 'id' sebagai Primary Key
    $id = $input['id'] ?? 0;

    if ($id) {
        $stmt = $con->prepare("DELETE FROM pegawai WHERE id=?");
        $stmt->bind_param("i", $id);
        if ($stmt->execute()) {
            if ($stmt->affected_rows > 0) {
                $response = ["isSuccess" => true, "message" => "Pegawai berhasil dihapus"];
            } else {
                $response = ["isSuccess" => false, "message" => "Gagal hapus pegawai: ID pegawai tidak ditemukan"];
            }
        } else {
            $response = ["isSuccess" => false, "message" => "Gagal hapus pegawai: " . $stmt->error];
        }
    } else {
        $response = ["isSuccess" => false, "message" => "ID pegawai tidak ditemukan"];
    }
}

echo json_encode($response);
?>