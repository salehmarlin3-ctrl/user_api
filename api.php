<?php
// File: user_api.php (atau api.php)

header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type");

include 'db.php'; // Pastikan koneksi database ada

$method = $_SERVER['REQUEST_METHOD'];

// =======================================================
// FUNGSI: Mendapatkan ID dari URL Path (untuk PUT dan DELETE)
// =======================================================
function getPathId() {
    $path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
    $parts = explode('/', $path);
    $id = end($parts);
    
    if (is_numeric($id) && $id > 0) {
        return (int) $id;
    }
    return null;
}
// =======================================================


switch ($method) {
    // =========================
    // 1️⃣ GET - Ambil Data User
    // =========================
    case 'GET':
        if (isset($_GET['id'])) {
            $id = intval($_GET['id']);
            $sql = "SELECT * FROM user WHERE id = $id";
            $result = $conn->query($sql);
            echo json_encode($result->fetch_assoc());
        } else {
            $sql = "SELECT * FROM user";
            $result = $conn->query($sql);
            $users = [];
            while ($row = $result->fetch_assoc()) {
                $users[] = $row;
            }
            echo json_encode($users);
        }
        break;

    // =========================
    // 2️⃣ POST - Tambah User
    // =========================
    case 'POST':
        $data = json_decode(file_get_contents("php://input"), true);
        if (!isset($data['username'], $data['email'], $data['password'])) {
            echo json_encode(["message" => "Data tidak lengkap. Diperlukan: username, email, password"]);
            exit;
        }

        $username = $conn->real_escape_string($data['username']);
        $email = $conn->real_escape_string($data['email']);
        $password = password_hash($data['password'], PASSWORD_BCRYPT);

        $sql = "INSERT INTO user (username, email, password)
                VALUES ('$username', '$email', '$password')";

        if ($conn->query($sql)) {
            echo json_encode(["message" => "User berhasil ditambahkan"]);
        } else {
            echo json_encode(["message" => "Gagal menambah user", "error" => $conn->error]);
        }
        break;

    // =========================
    // 3️⃣ PUT - Update User
    // =========================
    case 'PUT':
        $id = getPathId();
        if ($id === null) {
            parse_str($_SERVER['QUERY_STRING'], $params);
            if (isset($params['id'])) $id = intval($params['id']);
        }
        
        if ($id === null || $id <= 0) {
            echo json_encode(["message" => "ID user diperlukan"]);
            exit;
        }
        
        $data = json_decode(file_get_contents("php://input"), true);

        $fields = [];
        if (isset($data['username'])) $fields[] = "username='" . $conn->real_escape_string($data['username']) . "'";
        if (isset($data['email'])) $fields[] = "email='" . $conn->real_escape_string($data['email']) . "'";
        if (isset($data['password'])) $fields[] = "password='" . password_hash($data['password'], PASSWORD_BCRYPT) . "'";

        if (count($fields) === 0) {
            echo json_encode(["message" => "Tidak ada data untuk diperbarui"]);
            exit;
        }

        $sql = "UPDATE user SET " . implode(",", $fields) . " WHERE id = $id";

        if ($conn->query($sql)) {
             if ($conn->affected_rows > 0) {
                echo json_encode(["message" => "User berhasil diperbarui"]);
            } else {
                 echo json_encode(["message" => "Tidak ada perubahan atau ID tidak ditemukan"]);
            }
        } else {
            echo json_encode(["message" => "Gagal memperbarui user", "error" => $conn->error]);
        }
        break;

    // =========================
    // 4️⃣ DELETE - Hapus User
    // =========================
    case 'DELETE':
        $id = getPathId();
        if ($id === null) {
            parse_str($_SERVER['QUERY_STRING'], $params);
            if (isset($params['id'])) $id = intval($params['id']);
        }
        
        if ($id === null || $id <= 0) {
            echo json_encode(["message" => "ID user diperlukan"]);
            exit;
        }

        $sql = "DELETE FROM user WHERE id = $id";

        if ($conn->query($sql)) {
            if ($conn->affected_rows > 0) {
                echo json_encode(["message" => "User berhasil dihapus"]);
            } else {
                 echo json_encode(["message" => "Gagal menghapus user", "error" => "ID tidak ditemukan"]);
            }
        } else {
            echo json_encode(["message" => "Gagal menghapus user", "error" => $conn->error]);
        }
        break;

    default:
        // Jika tidak ada method yang didukung (defaultnya), kirim respons JSON
        echo json_encode(["message" => "Metode HTTP tidak didukung"]);
        break;
}

$conn->close();
?>