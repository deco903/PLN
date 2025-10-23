<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>iMeeting - Pesan Ruangan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar { width: 60px; height: 100vh; background-color: #1e88e5; position: fixed; top:0; left:0; }
        .content { margin-left: 80px; padding: 20px; }
        .navbar { background: linear-gradient(90deg,#00bcd4,#1976d2); color:white; padding:10px 20px; }
        .card { border:none; box-shadow:0 2px 5px rgba(0,0,0,0.1); border-radius:10px; }
        .form-section-title { font-weight:600; margin-bottom:10px; }
        .btn-simpan { background-color:#1976d2; color:white; }
        .btn-simpan:hover { background-color:#0d47a1; }
        .alert { border-radius: 10px; font-size: 0.95rem;}
        .alert ul { margin-bottom: 0; padding-left: 1.2rem;}
        .navbar .btn-light {background-color: #f1f1f1;border: none;color: #333;transition: 0.2s;}
        .navbar .btn-light:hover {background-color: #e2e2e2;}
        .btn-light {background-color: #f1f1f1;border: none;color: #333;transition: 0.2s;}
        .btn-light:hover {background-color: #e2e2e2;}
    </style>
</head>
<body>
    <div class="sidebar d-flex flex-column align-items-center justify-content-start pt-3">
        <img src="https://via.placeholder.com/40x40" alt="Logo" class="mb-3 rounded">
    </div>

    <div class="navbar d-flex justify-content-between align-items-center">
    <!-- Bagian kiri: logo + teks -->
        <div class="d-flex align-items-center">
            <img src="{{ asset('images/pln.png') }}" alt="Logo" width="36" height="36" class="me-2 rounded">
            <h5 class="m-0 text-white">iMeeting</h5>
        </div>

        <!-- Bagian kanan: user info -->
        <div class="d-flex align-items-center">
            <!-- Tombol Kontak Aduan -->
    <button class="btn btn-primary btn-sm me-3 px-3 fw-semibold">
        <i class="fa-solid fa-bullhorn me-1 text-light"></i> Kontak Aduan
    </button>

    <!-- Ikon Notifikasi -->
    <div class="position-relative me-3">
        <i class="bi bi-bell-fill fs-5 text-white"></i>
        <!-- Titik notifikasi merah kecil -->
        <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle"></span>
    </div>

    <!-- Foto Profil dan Nama User -->
    <img src="{{ asset('images/johndoe.webp') }}" alt="User" width="36" height="36"
         class="me-2 rounded-circle border border-light bg-light">
    <span class="me-2 text-white">John Doe</span>
        </div>
    </div>

    <div class="content">
        <bold><h4 class="mb-4">Pengajuan Perangkat</h4></bold>
        <p class="text-muted"> Pengajuan Perangkat &gt; Pegajuan Baru </p>


        <form action="" method="POST" id="formPesan">
            @csrf

            <div class="card p-4 mb-3">
                <h6 class="form-section-title">Informasi Ruang Meeting</h6>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Unit</label>
                        <select name="unit" id="unit" class="form-select" required>
                            <option value="">Pilih Unit</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Ruang Meeting</label>
                        <select name="ruangan" id="ruangan" class="form-select" required>
                            <option value="">Pilih Ruang Meeting</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-4 mb-2">
                    <label class="form-label">Kapasitas</label>
                    <input type="number" class="form-control" id="kapasitas" name="kapasitas" placeholder="Kapasitas" readonly required>
                </div>
            </div>

            <div class="card p-4 mb-3">
                <h6 class="form-section-title">Informasi Rapat</h6>

                <div class="row mb-3">
                    <div class="col-md-4">
                        <label class="form-label">Tanggal Rapat</label>
                        <input type="date" class="form-control" id="tanggal_rapat" name="tanggal_rapat" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Waktu Mulai</label>
                        <input type="time" class="form-control" id="waktu_mulai" name="waktu_mulai" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Waktu Selesai</label>
                        <input type="time" class="form-control" id="waktu_selesai" name="waktu_selesai" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jumlah Peserta</label>
                    <input type="number" class="form-control" id="jumlah_peserta" name="jumlah_peserta" min="1" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jenis Konsumsi</label><br>
                    <div class="form-check form-check-inline">
                        <!-- name is konsumsi[] so it can be submitted if needed -->
                        <input class="form-check-input konsumsi" type="checkbox" id="konsumsi_snack_siang" name="konsumsi[]" value="Snack Siang">
                        <label class="form-check-label" for="konsumsi_snack_siang">Snack Siang</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input konsumsi" type="checkbox" id="konsumsi_makan_siang" name="konsumsi[]" value="Makan Siang">
                        <label class="form-check-label" for="konsumsi_makan_siang">Makan Siang</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input class="form-check-input konsumsi" type="checkbox" id="konsumsi_snack_sore" name="konsumsi[]" value="Snack Sore">
                        <label class="form-check-label" for="konsumsi_snack_sore">Snack Sore</label>
                    </div>
                </div>

                <div class="mb-3 col-md-4">
                    <label class="form-label">Nominal Konsumsi</label>
                    <div class="input-group">
                        <span class="input-group-text">Rp.</span>
                        <input type="number" class="form-control" id="nominal_konsumsi" name="nominal_konsumsi" value="0" readonly>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end mt-3">
                <a href="" class="btn btn-secondary me-2">Batal</a>
                <button type="submit" class="btn btn-simpan">Simpan</button>
            </div>
        </form>
    </div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

</body>
</html>
