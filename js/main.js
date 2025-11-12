$(document).ready(function () {
    const themeToggle = $('#theme-toggle');
    const docElement = $(document.documentElement);

    function setToggleIcon() {
        themeToggle.html(
            docElement.hasClass('dark-mode') ?
                '<i class="bi bi-sun-fill"></i>' :
                '<i class="bi bi-moon-stars-fill"></i>'
        );
    }

    setToggleIcon();

    themeToggle.on('click', function () {
        docElement.toggleClass('dark-mode');
        localStorage.setItem('theme', docElement.hasClass('dark-mode') ? 'dark' : 'light');
        setToggleIcon();
    });

    function loadAnime(search = '') {
        $.ajax({
            url: 'aksi.php',
            method: 'GET',
            data: { action: 'read', search: search },
            success: function (response) {
                if (response.success) {
                    let animeListHtml = '';
                    if (response.data.length === 0) {
                        animeListHtml = `<div class="col-12 text-center"><p>Belum ada anime yang cocok.</p></div>`;
                    } else {
                        response.data.forEach(anime => {
                            const imageUrl = anime.gambar || 'https://via.placeholder.com/300x400/6c757d/ffffff?text=No+Image';

                            animeListHtml += `
                                <div class="col-md-6 col-lg-4">
                                    <div class="card h-100 shadow-sm">
                                        <img src="${imageUrl}"
                                             class="card-img-top"
                                             style="height: 200px; object-fit: cover;"
                                             alt="${anime.judul}"
                                             onerror="this.src='https://via.placeholder.com/300x400/6c757d/ffffff?text=No+Image'">
                                        <div class="card-header d-flex justify-content-between align-items-center">
                                            <h6 class="mb-0 text-truncate">${anime.judul}</h6>
                                            <span class="status-badge status-${anime.status.replace(' ', '-')}">${anime.status}</span>
                                        </div>
                                        <div class="card-body">
                                            <p class="card-text mb-1"><i class="bi bi-tags-fill text-muted"></i> <strong>Genre:</strong> ${anime.genre || 'N/A'}</p>
                                            <p class="card-text mb-1"><i class="bi bi-collection-play-fill text-muted"></i> <strong>Episode:</strong> ${anime.episode_terakhir}</p>
                                            <p class="card-text"><i class="bi bi-star-fill text-warning"></i> <strong>Rating:</strong> ${anime.rating}</p>
                                            <div class="d-flex justify-content-end gap-2 mt-3">
                                                <button class="btn btn-sm btn-outline-primary btn-edit" data-id="${anime.id}"><i class="bi bi-pencil-square"></i> Edit</button>
                                                <button class="btn btn-sm btn-outline-danger btn-delete" data-id="${anime.id}"><i class="bi bi-trash3-fill"></i> Hapus</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            `;
                        });
                    }
                    $('#animeList').html(animeListHtml);
                }
            },
            error: function () {
                $('#animeList').html('<div class="col-12 text-center text-danger"><p>Gagal memuat data. Periksa koneksi atau file `aksi.php`.</p></div>');
            },
            complete: function () {
                $('#loader-wrapper').fadeOut(500);
            }
        });
    }

    loadAnime();

    $('#searchInput').on('input', function () {
        const keyword = $(this).val().trim();
        loadAnime(keyword);
    });


    $('#btnTambahAnime').on('click', function () {
        $('#animeForm')[0].reset();
        $('#animeModalLabel').text('Tambah Anime Baru');
        $('#action').val('create');
        $('#animeId').val('');
    });


    $('#animeForm').on('submit', function (e) {
        e.preventDefault();
        const formData = new FormData(this);

        $.ajax({
            url: 'aksi.php',
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function (response) {
                if (response.success) {
                    $('#animeModal').modal('hide');
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: response.message,
                        timer: 1500,
                        showConfirmButton: false
                    });
                    loadAnime();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: response.message || 'Terjadi kesalahan.'
                    });
                }
            }
        });
    });

    $(document).on('click', '.btn-edit', function () {
        const id = $(this).data('id');
        $.ajax({
            url: 'aksi.php',
            method: 'GET',
            data: { action: 'get_by_id', id: id },
            success: function (response) {
                if (response.success) {
                    const anime = response.data;
                    $('#animeModalLabel').text('Edit Anime');
                    $('#action').val('update');
                    $('#animeId').val(anime.id);
                    $('#judul').val(anime.judul);
                    $('#genre').val(anime.genre);
                    $('#status').val(anime.status);
                    $('#episode_terakhir').val(anime.episode_terakhir);
                    $('#rating').val(anime.rating);

                    $('#animeModal').modal('show');
                }
            },
            error: function(xhr, status, error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: 'Gagal memuat data anime. Silakan coba lagi.'
                });
            }
        });
    });

    $(document).on('click', '.btn-delete', function () {
        const id = $(this).data('id');
        Swal.fire({
            title: 'Apakah kamu yakin?',
            text: "Data anime ini tidak akan bisa dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'aksi.php',
                    method: 'POST',
                    data: { action: 'delete', id: id },
                    success: function (response) {
                        if (response.success) {
                            Swal.fire('Terhapus!', response.message, 'success');
                            loadAnime();
                        }
                    }
                });
            }
        });
    });
});
