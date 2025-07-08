<?php
require_once 'config.php';
header('Content-Type: application/json');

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

function hapusGambarLama($id) {
    global $conn;
    $stmt = $conn->prepare("SELECT gambar FROM anime WHERE id = ?");
    $stmt->bind_param("i", $id);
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

        $query = "SELECT * FROM anime";
        if ($search !== '') {
            $query .= " WHERE judul LIKE ?";
            $query .= " ORDER BY $orderBy";
            $stmt = $conn->prepare($query);
            $like = "%" . $search . "%";
            $stmt->bind_param("s", $like);
            $stmt->execute();
            $result = $stmt->get_result();
        } else {
            $query .= " ORDER BY $orderBy";
            $result = $conn->query($query);
        }

        $animeList = [];
        while ($row = $result->fetch_assoc()) {
            $animeList[] = $row;
        }

        echo json_encode(['success' => true, 'data' => $animeList]);
        break;

    case 'create':
        $judul    = $_POST['judul'];
        $genre    = $_POST['genre'];
        $status   = $_POST['status'];
        $episode  = (int)$_POST['episode_terakhir'];
        $rating   = (float)$_POST['rating'];
        $gambar   = uploadGambar();

        $stmt = $conn->prepare("INSERT INTO anime (judul, genre, status, episode_terakhir, rating, gambar) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssids", $judul, $genre, $status, $episode, $rating, $gambar);

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Anime berhasil ditambahkan!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal menambahkan anime.']);
        }
        break;

    case 'get_by_id':
        $id = (int)$_GET['id'];
        $stmt = $conn->prepare("SELECT * FROM anime WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();
        $anime = $result->fetch_assoc();
        echo json_encode(['success' => true, 'data' => $anime]);
        break;

    case 'update':
        $id       = (int)$_POST['id'];
        $judul    = $_POST['judul'];
        $genre    = $_POST['genre'];
        $status   = $_POST['status'];
        $episode  = (int)$_POST['episode_terakhir'];
        $rating   = (float)$_POST['rating'];
        $gambarBaru = uploadGambar();

        if ($gambarBaru !== '') {
            hapusGambarLama($id);
            $stmt = $conn->prepare("UPDATE anime SET judul=?, genre=?, status=?, episode_terakhir=?, rating=?, gambar=? WHERE id=?");
            $stmt->bind_param("sssidsi", $judul, $genre, $status, $episode, $rating, $gambarBaru, $id);
        } else {
            $stmt = $conn->prepare("UPDATE anime SET judul=?, genre=?, status=?, episode_terakhir=?, rating=? WHERE id=?");
            $stmt->bind_param("sssidi", $judul, $genre, $status, $episode, $rating, $id);
        }

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Data anime berhasil diperbarui!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal memperbarui data.']);
        }
        break;

    case 'delete':
        $id = (int)$_POST['id'];
        hapusGambarLama($id);
        $stmt = $conn->prepare("DELETE FROM anime WHERE id = ?");
        $stmt->bind_param("i", $id);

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
