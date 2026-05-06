<?php
require_once 'config/koneksi.php';

// Query ambil data
$query = "SELECT * FROM tb_absensi ORDER BY id DESC";
$result = $conn->query($query);

// Cek error query
if (!$result) {
    die("Query gagal: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Absensi - Dark Pastel Brown</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* Custom Warna Coklat yang Lebih Gelap dan Tegas */
        body {
            background-color: #f5edea; /* Background krem dengan tone abu-abu hangat */
            color: #3e2723; /* Coklat tua (Coffee Bean) */
        }

        .card {
            border: none;
            border-radius: 15px;
            background-color: #ffffff;
        }

        .card-header {
            background-color: #8d6e63 !important; /* Coklat medium-dark */
            color: #ffffff !important;
            border-bottom: none;
            border-radius: 15px 15px 0 0 !important;
        }

        .btn-primary {
            background-color: #5d4037 !important; /* Coklat tua solid */
            border: none;
            transition: 0.3s;
        }

        .btn-primary:hover {
            background-color: #3e2723 !important; /* Lebih gelap saat hover */
            transform: translateY(-1px);
        }

        .table-pastel-header {
            background-color: #d7ccc8 !important; /* Coklat muda untuk kontras header tabel */
            color: #3e2723;
        }

        .table-hover tbody tr:hover {
            background-color: #fdf5f2;
        }

        /* Badge warna pastel dengan teks lebih gelap agar terbaca */
        .badge-hadir { background-color: #a5d6a7; color: #1b5e20; }
        .badge-sakit { background-color: #fff59d; color: #f57f17; }
        .badge-izin { background-color: #81d4fa; color: #01579b; }
        .badge-alpa { background-color: #ef9a9a; color: #b71c1c; }

        .modal-header {
            background-color: #5d4037;
            color: #ffffff;
        }

        .btn-outline-secondary {
            color: #5d4037;
            border-color: #5d4037;
        }

        .btn-outline-secondary:hover {
            background-color: #5d4037;
            color: white;
        }
    </style>
</head>
<body>

    <div class="container mt-5 mb-5">
        <div class="card shadow">
            <div class="card-header d-flex justify-content-between align-items-center py-3">
                <h4 class="m-0 fw-bold">Data Absensi Siswa</h4>
                <button type="button" class="btn btn-primary btn-sm px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
                    + Tambah Data
                </button>
            </div>
            
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover text-center align-middle">
                        <thead class="table-pastel-header">
                            <tr>
                                <th>No</th>
                                <th>Nama Siswa</th>
                                <th>Kelas</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                            ?>
                                    <tr>
                                        <td><?= $no++; ?></td>
                                        <td class="fw-bold" style="color: #4e342e;"><?= htmlspecialchars($row['nama_siswa']); ?></td>
                                        <td><?= htmlspecialchars($row['kelas']); ?></td>
                                        <td><?= htmlspecialchars($row['tanggal']); ?></td>
                                        <td>
                                            <?php 
                                                $status = strtolower($row['keterangan']);
                                                $badgeClass = 'badge-hadir'; 
                                                if($status == 'sakit') $badgeClass = 'badge-sakit';
                                                if($status == 'izin') $badgeClass = 'badge-izin';
                                                if($status == 'alpa') $badgeClass = 'badge-alpa';
                                            ?>
                                            <span class="badge <?= $badgeClass ?> p-2 px-3"><?= ucfirst($row['keterangan']); ?></span>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="edit.php?id=<?= $row['id']; ?>" class="btn btn-outline-secondary btn-sm">Edit</a>
                                                <a href="hapus.php?id=<?= $row['id']; ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Yakin ingin menghapus data ini?')">Hapus</a>
                                            </div>
                                        </td>
                                    </tr>
                            <?php
                                }
                            } else {
                                echo "<tr><td colspan='6' class='text-muted py-4'>Belum ada data absensi.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- MODAL TAMBAH DATA -->
    <div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Absensi</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="tambah.php" method="POST">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label fw-bold">Nama Siswa</label>
                            <input type="text" class="form-control" name="nama_siswa" placeholder="Masukkan nama lengkap" required style="border-color: #d7ccc8;">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Kelas</label>
                            <input type="text" class="form-control" name="kelas" placeholder="Contoh: XI PPLG 3" required style="border-color: #d7ccc8;">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Tanggal</label>
                            <input type="date" class="form-control" name="tanggal" value="<?= date('Y-m-d'); ?>" required style="border-color: #d7ccc8;">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-bold">Status</label>
                            <select class="form-select" name="keterangan" required style="border-color: #d7ccc8;">
                                <option value="Hadir">Hadir</option>
                                <option value="Sakit">Sakit</option>
                                <option value="Izin">Izin</option>
                                <option value="Alpa">Alpa</option>
                            </select>
                        </div>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary px-4">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>