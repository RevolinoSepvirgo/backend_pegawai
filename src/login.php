<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json");
include 'index.php';

$input = json_decode(file_get_contents("php://input"), true);
$username = $input['username'] ?? '';
$password = $input['password'] ?? '';

$response = [];

if ($username && $password) {
    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $response['isSuccess'] = true;
            $response['message'] = "6 berhasil";
            $response['data'] = $user;
        } else {
            $response['isSuccess'] = false;
            $response['message'] = "Password salah";
            $response['data'] = null;
        }
    } else {
        $response['isSuccess'] = false;
        $response['message'] = "Username tidak ditemukan";
        $response['data'] = null;
    }
    $stmt->close();
} else {
    $response['isSuccess'] = false;
    $response['message'] = "Username dan password harus diisi";
    $response['data'] = null;
}

echo json_encode($response);
?>