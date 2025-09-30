<!DOCTYPE html>
<html>
<head>
    <title>Form Biodata Mahasiswa</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Biodata Mahasiswa</h1>
        
        <div class="box">
            <h2>Pencarian</h2>
            <form method="GET">
                <input type="text" name="keyword" placeholder="Masukkan kata kunci">
                <button type="submit">Cari</button>
            </form>
            
            <?php
            if(isset($_GET['keyword'])) {
                $keyword = $_GET['keyword'];
                echo "<div class='hasil-cari'>";
                echo "Anda mencari data dengan kata kunci: <strong>$keyword</strong>";
                echo "</div>";
            }
            ?>
        </div>

        <div class="box">
            <h2>Form Biodata Mahasiswa</h2>
            <form method="POST">
                <label>Nama Lengkap:</label>
                <input type="text" name="nama" required>
                
                <label>NIM:</label>
                <input type="text" name="nim" required>
                
                <label>Program Studi:</label>
                <select name="prodi" required>
                    <option value="">Pilih Prodi</option>
                    <option value="Informatika">Informatika</option>
                    <option value="Teknik Elektro">Statistika</option>
                    <option value="Sistem Informasi">Teknik Kimia</option>
                    <option value="Teknik Elektro">Teknik Elektro</option>
                    <option value="Teknik Elektro">Teknik Industri</option>
                    <option value="Teknik Elektro">Teknik Metalurgi</option>
                    <option value="Teknik Elektro">Teknik Mesin</option>
                </select>
                
                <label>Jenis Kelamin:</label>
                <div class="pilihan">
                    <label><input type="radio" name="jenis_kelamin" value="Laki-laki" required> Laki-laki</label>
                    <label><input type="radio" name="jenis_kelamin" value="Perempuan"> Perempuan</label>
                </div>
                
                <label>Hobi:</label>
                <div class="pilihan">
                    <label><input type="checkbox" name="hobi[]" value="Membaca"> Membaca</label>
                    <label><input type="checkbox" name="hobi[]" value="Olahraga"> Olahraga</label>
                    <label><input type="checkbox" name="hobi[]" value="Musik"> Musik</label>
                    <label><input type="checkbox" name="hobi[]" value="Musik"> Fotografi</label>
                    <label><input type="checkbox" name="hobi[]" value="Musik"> Berkebun</label>
                </div>
                
                <label>Alamat:</label>
                <textarea name="alamat" rows="5" placeholder="Masukkan alamat lengkap" required></textarea>
                
                <button type="submit" name="submit">Kirim</button>
            </form>
        </div>

        <?php
        if($_POST && isset($_POST['submit'])) {
            echo "<div class='box hasil'>";
            echo "<h2><center>Data Mahasiswa<center></h2>";
            echo "<table>";
            echo "<tr><th colspan= 2 >Data</th></tr>";
            echo "<tr><td>Nama Lengkap</td><td>".$_POST['nama']."</td></tr>";
            echo "<tr><td>NIM</td><td>".$_POST['nim']."</td></tr>";
            echo "<tr><td>Program Studi</td><td>".$_POST['prodi']."</td></tr>";
            echo "<tr><td>Jenis Kelamin</td><td>".$_POST['jenis_kelamin']."</td></tr>";
            
            $hobi = isset($_POST['hobi']) ? implode(", ", $_POST['hobi']) : "Tidak ada hobi yang dipilih";
            echo "<tr><td>Hobi</td><td>$hobi</td></tr>";
            
            echo "<tr><td>Alamat</td><td>".nl2br($_POST['alamat'])."</td></tr>";
            echo "</table>";
            echo "</div>";
        }
        ?>
    </div>
</body>
</html>