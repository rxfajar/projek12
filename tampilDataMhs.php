<?php
include "koneksi.php";
$data = mysqli_query($koneksi, "SELECT * FROM mhs ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Data Mahasiswa</title>
    <link rel="stylesheet" href="style_mhs.css?v=1">
</head>

<body>
    <pre>
NIM: A12.2024.07262
NAMA: Rayhan Fajariyan
</pre>

    <h2>Daftar Data Mahasiswa</h2>
    <a href="tambahDataMhs.php" class="add-link">Tambah Data Baru</a>
    <br><br>

    <div class="data-container">
        <table>
            <tr>
                <th>ID</th>
                <th>NIM</th>
                <th>Nama</th>
                <th>Tempat Lahir</th>
                <th>Tanggal Lahir</th>
                <th>Jml Sdr</th>
                <th>Alamat</th>
                <th>Kota</th>
                <th>JK</th>
                <th>Status</th>
                <th>Hobi</th>
                <th>Email</th>
                <th colspan="2" style="text-align: center;">Aksi</th>
            </tr>

            <?php while ($row = mysqli_fetch_assoc($data)): ?>
                <tr>
                    <td><?= htmlspecialchars($row['id']) ?></td>
                    <td><?= htmlspecialchars($row['nim']) ?></td>
                    <td><?= htmlspecialchars($row['nama']) ?></td>
                    <td><?= htmlspecialchars($row['tempatLahir']) ?></td>
                    <td><?= htmlspecialchars($row['tanggalLahir']) ?></td>
                    <td><?= htmlspecialchars($row['jmlSaudara']) ?></td>
                    <td><?= htmlspecialchars($row['alamat']) ?></td>
                    <td><?= htmlspecialchars($row['kota']) ?></td>
                    <td><?= htmlspecialchars($row['jenisKelamin']) ?></td>
                    <td><?= htmlspecialchars($row['statusKeluarga']) ?></td>
                    <td><?= htmlspecialchars($row['hobi']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><a href="koreksiMhs.php?kode=<?php echo $row['id'] ?>" class="btn-action btn-edit">Edit</a></td>
                    <td><a href="hapusMhs.php?kode=<?php echo $row["id"] ?>" onclick="return confirm('Yakin dihapus nih?')"
                            class="btn-action btn-delete">Hapus</a></td>
                </tr>
            <?php endwhile; ?>
        </table>
    </div>
</body>

</html>