<?php
session_start();
require_once 'config.php';
header('Content-Type: application/json');

// Validasi user harus login
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Anda harus login terlebih dahulu.']);
    exit;
}

$userId = $_SESSION['user_id'];
$action = $_POST['action'] ?? $_GET['action'] ?? '';

function uploadGambar($inputName = 'gambar') {
    if (!isset($_FILES[$inputName]) || $_FILES[$inputName]['error'] !== UPLOAD_ERR_OK) {
        return '';
    }

    $ext = pathinfo($_FILES[$inputName]['name'], PATHINFO_EXTENSION);
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

    if (!in_array(strtolower($ext), $allowed)) {
        return '';
    }

    $targetDir = 'uploads/';
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0755, true);
    }

    $filename = uniqid('anime_') . '.' . $ext;
    $filepath = $targetDir . $filename;

    if (move_uploaded_file($_FILES[$inputName]['tmp_name'], $filepath)) {
        return $filepath;
    }

    return '';
}

function hapusGambarLama($id, $userId) {
    global $conn;
    $stmt = $conn->prepare("SELECT gambar FROM anime WHERE id = ? AND user_id = ?");
    $stmt->bind_param("ii", $id, $userId);
    $stmt->execute();
    $result = $stmt->get_result();
    $anime = $result->fetch_assoc();
    if ($anime && !empty($anime['gambar']) && file_exists($anime['gambar'])) {
        unlink($anime['gambar']);
    }
}

// --- ACTIONS ---
switch ($action) {

    case 'read':
        $search = $_GET['search'] ?? '';
        $sort   = $_GET['sort'] ?? ''; // format: kolom-order, contoh: judul-asc

        $allowedSorts = ['judul', 'rating', 'episode_terakhir'];
        $allowedOrder = ['asc', 'desc'];
        $orderBy = 'last_updated DESC'; // default

        // Validasi & parsing sort
        if (strpos($sort, '-') !== false) {
            [$kolom, $urutan] = explode('-', $sort);
            if (in_array($kolom, $allowedSorts) && in_array($urutan, $allowedOrder)) {
                $orderBy = "$kolom $urutan";
            }
        }

        // Filter berdasarkan user_id yang login
        $query = "SELECT * FROM anime WHERE user_id = ?";
        if ($search !== '') {
            $query .= " AND judul LIKE ?";
            $query .= " ORDER BY $orderBy";
            $stmt = $conn->prepare($query);
            $like = "%" . $search . "%";
            $stmt->bind_param("is", $userId, $like);
            $stmt->execute();
            $result = $stmt->get_result();
        } else {
            $query .= " ORDER BY $orderBy";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("i", $userId);
            $stmt->execute();
            $result = $stmt->get_result();
        }

        $animeList = [];
        while ($row = $result->fetch_assoc()) {
            $animeList[] = $row;
        }

        echo json_encode(['success' => true, 'data' => $animeList]);
        break;

    case 'create':
        $judul    = $_POST['judul'];
        $genre    = isset($_POST['genre']) ? $_POST['genre'] : '';
        $status   = $_POST['status'];
        $episode  = (int)$_POST['episode_terakhir'];
        $rating   = (float)$_POST['rating'];

        // Upload gambar manual
        $gambar = uploadGambar();

        // Insert dengan user_id dari session
        $stmt = $conn->prepare("INSERT INTO anime (user_id, judul, genre, status, episode_terakhir, rating, gambar) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("isssids", $userId, $judul, $genre, $status, $episode, $rating, $gambar);

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Anime berhasil ditambahkan!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal menambahkan anime.']);
        }
        break;

    case 'get_by_id':
        $id = (int)$_GET['id'];
        // Pastikan hanya mengambil data milik user yang login
        $stmt = $conn->prepare("SELECT * FROM anime WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ii", $id, $userId);
        $stmt->execute();
        $result = $stmt->get_result();
        $anime = $result->fetch_assoc();

        if ($anime) {
            echo json_encode(['success' => true, 'data' => $anime]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Data tidak ditemukan atau Anda tidak memiliki akses.']);
        }
        break;

    case 'update':
        $id       = (int)$_POST['id'];
        $judul    = $_POST['judul'];
        $genre    = isset($_POST['genre']) ? $_POST['genre'] : '';
        $status   = $_POST['status'];
        $episode  = (int)$_POST['episode_terakhir'];
        $rating   = (float)$_POST['rating'];

        // Validasi kepemilikan data sebelum update
        $checkStmt = $conn->prepare("SELECT id FROM anime WHERE id = ? AND user_id = ?");
        $checkStmt->bind_param("ii", $id, $userId);
        $checkStmt->execute();
        $checkResult = $checkStmt->get_result();

        if ($checkResult->num_rows === 0) {
            echo json_encode(['success' => false, 'message' => 'Data tidak ditemukan atau Anda tidak memiliki akses untuk mengubah data ini.']);
            break;
        }

        // Upload gambar baru (jika ada)
        $gambarBaru = uploadGambar();

        if ($gambarBaru !== '') {
            // Hapus gambar lama
            hapusGambarLama($id, $userId);

            $stmt = $conn->prepare("UPDATE anime SET judul=?, genre=?, status=?, episode_terakhir=?, rating=?, gambar=? WHERE id=? AND user_id=?");
            $stmt->bind_param("sssidsii", $judul, $genre, $status, $episode, $rating, $gambarBaru, $id, $userId);
        } else {
            $stmt = $conn->prepare("UPDATE anime SET judul=?, genre=?, status=?, episode_terakhir=?, rating=? WHERE id=? AND user_id=?");
            $stmt->bind_param("sssidii", $judul, $genre, $status, $episode, $rating, $id, $userId);
        }

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Data anime berhasil diperbarui!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal memperbarui data.']);
        }
        break;

    case 'delete':
        $id = (int)$_POST['id'];

        // Validasi kepemilikan data sebelum delete
        $checkStmt = $conn->prepare("SELECT id FROM anime WHERE id = ? AND user_id = ?");
        $checkStmt->bind_param("ii", $id, $userId);
        $checkStmt->execute();
        $checkResult = $checkStmt->get_result();

        if ($checkResult->num_rows === 0) {
            echo json_encode(['success' => false, 'message' => 'Data tidak ditemukan atau Anda tidak memiliki akses untuk menghapus data ini.']);
            break;
        }

        hapusGambarLama($id, $userId);
        $stmt = $conn->prepare("DELETE FROM anime WHERE id = ? AND user_id = ?");
        $stmt->bind_param("ii", $id, $userId);

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Anime berhasil dihapus.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal menghapus anime.']);
        }
        break;

    default:
        echo json_encode(['success' => false, 'message' => 'Aksi tidak dikenali.']);
        break;
}

$conn->close();
