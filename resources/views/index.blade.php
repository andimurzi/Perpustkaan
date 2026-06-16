<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <title>Perpustakaan Madani</title>

    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        /* Header dengan gradasi warna modern agar tidak kaku */
        .header-gradient {
            background: linear-gradient(135deg, #1e3c72, #2a5298);
            border-radius: 0 0 20px 20px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        /* Custom card agar terlihat lebih halus dan timbul */
        .card-custom {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            background-color: #ffffff;
        }
        .form-control:focus, .form-select:focus {
            border-color: #2a5298;
            box-shadow: 0 0 0 0.25rem rgba(42, 82, 152, 0.15);
        }
    </style>
</head>

<body>

    <div class="header-gradient text-white py-5 mb-4">
        <div class="container text-center">
            <h1 class="fw-bold mb-2"><i class="fa-solid fa-book-bookmark me-2"></i>Perpustakaan Madani</h1>
            <p class="mb-0 opacity-75 fs-5">Selamat Datang, <span class="fw-bold text-warning text-uppercase">{{ Auth::user()->username }}</span> di Panel Utama</p>
        </div>
    </div>

    <div class="container mb-5">

        <div class="card card-custom mb-4">
            <div class="card-body p-4">
                <div class="row g-3 align-items-end">

                    <div class="col-lg-5">
                        <label for="searchKey" class="form-label fw-bold text-muted small text-uppercase">Cari Koleksi Buku</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0 text-muted"><i class="fa-solid fa-font"></i></span>
                            <input type="text" id="searchKey" class="form-control bg-light border-start-0 py-2" placeholder="Masukkan ID atau Judul Buku...">
                        </div>
                    </div>

                    <div class="col-lg-4">
                        <div class="d-flex gap-2">
                            <button type="button" id="cari" class="btn btn-success py-2 w-100 fw-semibold" onclick="caripustaka();">
                                <i class="fa-solid fa-magnifying-glass me-2"></i>Cari
                            </button>
                            <button type="button" id="lihat" class="btn btn-outline-primary py-2 w-100 fw-semibold" onclick="lihatpustaka();">
                                <i class="fa-solid fa-border-all me-2"></i>Lihat Semua
                            </button>
                        </div>
                    </div>

                    <div class="col-lg-3 border-start ps-lg-4">
                        @if (Auth::user()->status == "admin")
                        <button type="button" id="isi" class="btn btn-primary w-100 fw-bold mb-2 py-2"
                            data-bs-toggle="modal" data-bs-target="#ModalInsert">
                            <i class="fa-solid fa-plus me-2"></i>Tambah Buku
                        </button>
                        @endif

                        <form action="/logout" method="POST" class="m-0">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger w-100 fw-semibold py-2">
                                <i class="fa-solid fa-arrow-right-from-bracket me-2"></i>Keluar Sistem
                            </button>
                        </form>
                    </div>

                </div>
            </div>
        </div>

        <div class="card card-custom">
            <div class="card-header bg-white border-bottom py-3 d-flex align-items-center justify-content-between">
                <h5 class="fw-bold mb-0 text-dark">
                    <i class="fa-solid fa-table-list text-primary me-2"></i>Daftar Katalog Buku
                </h5>
                <span class="badge bg-secondary opacity-75">Sistem Realtime</span>
            </div>
            <div class="card-body p-4">
                <div id="tabel" class="table-responsive">
                    </div>
            </div>
        </div>

    </div>

    <div class="modal fade" id="ModalInsert" tabindex="-1" aria-labelledby="ModalInsertLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg">
            <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
                <form id="formdata" method="POST" action="/simpanBuku" enctype="multipart/form-data">
                    {{ csrf_field() }}

                    <div class="modal-header text-white border-0" style="background: linear-gradient(135deg, #1e3c72, #2a5298);">
                        <div>
                            <h5 class="modal-title fw-bold" id="ModalInsertLabel"><i class="fa-solid fa-book-medical me-2"></i>Tambah Buku Baru</h5>
                            <small class="opacity-75">Isi formulir di bawah ini secara lengkap</small>
                        </div>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body p-4 bg-light">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="idbuku_input" class="form-label fw-semibold text-muted small">ID Buku</label>
                                <input type="text" id="idbuku_input" name="idBuku" class="form-control py-2" required placeholder="Contoh: BUKU-001">
                            </div>
                            <div class="col-md-6">
                                <label for="NamaBuku" class="form-label fw-semibold text-muted small">Judul Buku</label>
                                <input type="text" id="NamaBuku" name="NamaBuku" class="form-control py-2" required placeholder="Masukkan Judul Lengkap">
                            </div>
                            <div class="col-md-6">
                                <label for="NamaPengarang" class="form-label fw-semibold text-muted small">Nama Pengarang</label>
                                <input type="text" id="NamaPengarang" name="NamaPengarang" class="form-control py-2" required placeholder="Nama Penulis Buku">
                            </div>
                            <div class="col-md-6">
                                <label for="qty" class="form-label fw-semibold text-muted small">Stok / Jumlah</label>
                                <input type="number" id="qty" name="qty" min="1" max="100" class="form-control py-2" required placeholder="0">
                            </div>
                            <div class="col-md-6">
                                <label for="Kategori" class="form-label fw-semibold text-muted small">Kategori</label>
                                <select name="Kategori" id="Kategori" class="form-select py-2" required>
                                    <option value="" selected disabled>Pilih rumpun kategori...</option>
                                    <option value="Keislaman">Keislaman</option>
                                    <option value="Fiksi">Fiksi</option>
                                    <option value="Saintek">Saintek</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="Cover" class="form-label fw-semibold text-muted small">Cover Buku (Gambar)</label>
                                <input type="file" id="Cover" name="Cover" class="form-control py-2" accept="image/*">
                            </div>
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger mt-3 border-0 shadow-sm">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>

                    <div class="modal-footer border-0 bg-white">
                        <button type="button" class="btn btn-light px-4 text-secondary fw-semibold" data-bs-dismiss="modal">Batal</button>
                        <input type="submit" class="btn btn-primary px-4 fw-bold" value="Simpan Data" id="submit">
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous">
    </script>
    <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
        crossorigin="anonymous"></script>

    <script type="text/javascript">
        function lihatpustaka() {
            $('#tabel').empty();
            $.ajax({
                type: "GET",
                url: "/tabel",
                success: function(data) {
                    $('#tabel').html(data);
                },
                error: function(xhr, status, error) {
                    console.error("AJAX Error: ", error);
                    $('#tabel').html(`<div class="alert alert-danger mb-0">Gagal memuat data tabel.</div>`);
                }
            });
        }

        function caripustaka() {
            var keyword = $('#searchKey').val();
            if (!keyword || keyword.trim() === "") {
                alert("Masukkan kata kunci pencarian terlebih dahulu!");
                return;
            }
            $.ajax({
                type: "GET",
                url: "/searchBuku",
                data: { search: keyword },
                success: function(data) {
                    $('#tabel').html(data);
                },
                error: function() {
                    alert("Gagal melakukan pencarian.");
                }
            });
        }
    </script>
</body>
</html>
