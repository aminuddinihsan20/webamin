<?php
session_start();
if (!isset($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Anime Update Tracker</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link rel="stylesheet" href="css/style.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <script>
        if (localStorage.getItem('theme') === 'dark') {
            document.documentElement.classList.add('dark-mode');
        }
    </script>
</head>

<body>
    <div id="loader-wrapper">
        <div class="loader"></div>
    </div>

    <button id="theme-toggle" class="btn btn-primary rounded-circle">
        <i class="bi bi-moon-stars-fill"></i>
    </button>

    <nav class="navbar navbar-expand-lg sticky-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">🌸 Anime Tracker</a>
            <div class="d-flex align-items-center gap-2">
                <span class="text-muted me-2">Hi, <?php echo htmlspecialchars($_SESSION['user']); ?>!</span>
                <button class="btn btn-outline-secondary" onclick="location.href='logout.php'">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </button>
                <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#animeModal" id="btnTambahAnime">
                    <i class="bi bi-plus-circle-fill"></i> Tambah Anime
                </button>
            </div>
        </div>
    </nav>

    <main class="container py-5">
        <!-- Form Search -->
        <div class="row mb-4">
            <div class="col-md-6 offset-md-3">
                <input type="text" id="searchInput" class="form-control" placeholder="🔍 Cari anime berdasarkan judul...">
            </div>
        </div>


        <div id="animeList" class="row g-4">
            <!-- Card Anime akan dimuat di sini -->
        </div>
    </main>

    <div class="modal fade" id="animeModal" tabindex="-1" aria-labelledby="animeModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="animeModalLabel">Tambah Anime Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="animeForm" enctype="multipart/form-data">
                        <input type="hidden" id="animeId" name="id">
                        <input type="hidden" id="action" name="action" value="create">

                        <div class="mb-3">
                            <label for="judul" class="form-label">Judul Anime</label>
                            <input type="text" class="form-control" id="judul" name="judul" required>
                        </div>

                        <div class="mb-3">
                            <label for="genre" class="form-label">Genre</label>
                            <input type="text" class="form-control" id="genre" name="genre">
                        </div>

                        <div class="mb-3">
                            <label for="gambar" class="form-label">Upload Gambar</label>
                            <input type="file" class="form-control" id="gambar" name="gambar" accept="image/*">
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="Watching">Watching</option>
                                    <option value="Completed">Completed</option>
                                    <option value="On-Hold">On-Hold</option>
                                    <option value="Dropped">Dropped</option>
                                    <option value="Plan to Watch">Plan to Watch</option>
                                </select>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="episode_terakhir" class="form-label">Episode Terakhir</label>
                                <input type="number" class="form-control" id="episode_terakhir" name="episode_terakhir" value="0" min="0">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="rating" class="form-label">Rating (1-10)</label>
                            <input type="number" class="form-control" id="rating" name="rating" step="0.1" min="0" max="10" value="0">
                        </div>

                        <button type="submit" class="btn btn-primary w-100">Simpan</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="js/main.js"></script>

</body>

</html>