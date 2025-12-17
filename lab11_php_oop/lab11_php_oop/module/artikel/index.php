<h3>Daftar User</h3>
<div style="margin-bottom: 15px;">
    <a href="tambah" style="padding: 5px 10px; background: #007bff; color: white; text-decoration: none;">+ Tambah Data</a>
</div>

<table border="1" cellpadding="10" cellspacing="0" width="100%">
    <thead>
        <tr style="background-color: #f2f2f2;">
            <th>No</th>
            <th>Nama</th>
            <th>Email</th>
            <th>Jenis Kelamin</th>
            <th>Agama</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $db = new Database();
        // Mengambil data dari tabel 'users'
        // Menggunakan method query() manual karena method get() di modul hanya mereturn 1 baris (fetch_assoc)
        $sql = "SELECT * FROM users";
        $result = $db->query($sql);

        if ($result->num_rows > 0) {
            $i = 1;
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $i++ . "</td>";
                echo "<td>" . $row['nama'] . "</td>";
                echo "<td>" . $row['email'] . "</td>";
                echo "<td>" . ($row['jenis_kelamin'] == 'L' ? 'Laki-laki' : 'Perempuan') . "</td>";
                echo "<td>" . $row['agama'] . "</td>";
                echo "<td>
                        <a href='ubah?id=" . $row['id'] . "'>Ubah</a> | 
                        <a href='hapus?id=" . $row['id'] . "' onclick='return confirm(\"Yakin hapus?\")'>Hapus</a>
                      </td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='6' align='center'>Belum ada data.</td></tr>";
        }
        ?>
    </tbody>
</table>