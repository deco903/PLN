<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>iMeeting - Ruang Meeting</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar {
            width: 60px; height: 100vh;
            background-color: #1e88e5; position: fixed; top: 0; left: 0;
        }
        .content { margin-left: 80px; padding: 20px; }
        .navbar {
            background: linear-gradient(90deg, #00bcd4, #1976d2);
            color: white; padding: 10px 20px;
        }
        .btn-pesan {
            background-color: #1976d2; color: white;
        }
        .btn-pesan:hover {
            background-color: #0d47a1;
        }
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
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4>Ruang Meeting</h4>
            <a href="{{ route('ruang-meeting.create') }}" class="btn btn-pesan">+ Pesan Ruangan</a>
        </div>
        <div class="d-flex justify-content-between align-items-center mb-3">
            <p class="text-muted">Ruang Meeting</p>
        </div>


        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

    </div>
</body>
</html>
