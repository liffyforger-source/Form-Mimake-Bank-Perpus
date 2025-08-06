<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form peminjaman buku</title>
</head>
<style>
    form {
        width: 500px;
        margin: 0 auto;
        padding: 20px;
        color: white;
    }
    label {
        font-family: times new roman;
        font-size: 20px;
        color: white;
    }
    body {
        font-family: times new roman;
        background-color: #f4f4f4;
    }
    h1 {
        font-family: times new roman;
        color: #333;
    }
    .panggil {
        font-family: times new roman;
        color: #555;
        text-align: left;
        margin-left: 500px;     
    }
    
    input, select, button {
        width: 100%;
        padding: 10px;
        margin: 5px 0;
        border: 1px solid #ccc;
        border-radius: 1px;
    }
    hr {
        background-color: #001BB7;
        border:2px solid #1C352D;
        border-radius: 2px;
    }
    footer {
        text-align: center;
        font-family: arial,sans-serif,;
        color: black;
        margin-top: 70px;
        font-size: 20px;
    }
    header {
        text-align: center;
        font-family: times new roman;
        color: white;
        background-color: #36454F;
        padding: 10px 0;
        font-size: 24px;
        margin-bottom: 20px;
    }
    .container {
        width: 540px;
        margin: 0 auto;
        padding: 20px;
        background-color: #36454F;
        border-radius: 10px;
    }
</style>
<body>
    <header>PEMINJAMAN BUKU</header>
    <div class="container">
    <form action="formperpus.php" method="POST">
    <h3 style="text-align:center;">SMK NEGERI 1 SUBANG</h3> <br>
        <label>NAMA:</label>
        <input type="text" name="nama" required><br><br>
        <label>NISN:</label>
        <input type="number" name="nisn" required><br><br>
        <label>KELAS:</label>
        <input type="text" name="kelas" required><br><br>
        <label>JENIS BUKU</label>
        <select name="jenis_buku" required>
           <option value="buku mapel">Buku Pelajaran</option>
           <option value="buku fiksi">Buku Fiksi</option>
           <option value="buku nonfiksi">Buku Nonfiksi</option>
           <option value="kamus">Kamus</option>
        </select><br><br>
        <label>JUDUL BUKU:</label>
        <input type="text" name="judul_buku" required><br><br>
        <label>JUMLAH BUKU:</label>
        <input type="number" name="jumlah_buku" required><br><br>
        <label>KODE BUKU</label>
        <input type="number" name="kode_buku" required><br><br>
        <label>TANGGAL PINJAM:</label>
        <input type="date" name="tanggal_pinjam" required><br><br>
        <label>TANGGAL KEMBALI:</label>
        <input type="date" name="tanggal_kembali" required><br><br> 
        <label>Catatan: jika buku hilang saya siap mempertanggung jawabkannya.</label>
        <input type="checkbox" name="catatan" required>
        <br><br>
        <button type="submit" name="submit">Kirim</button>
    </form>
    </div>
    <hr>
 <?php
 $nama= $kelas= $nisn= $Jb= $jdl= $jml= $k= $tp= $tk="";

    if(isset($_POST['submit'])) {
    // Ambil data dari form
    $nama = $_POST['nama'];
    $nisn = $_POST['nisn'];
    $kelas = $_POST['kelas'];
    $Jb = $_POST['jenis_buku'];
    $jdl = $_POST['judul_buku'];
    $jml = $_POST['jumlah_buku'];
    $k = $_POST['kode_buku'];
    $tp = $_POST['tanggal_pinjam'];
    $tk = $_POST['tanggal_kembali'];
        //pemanggilan data
    echo "<div class='panggil'>
     <h1>Data Peminjaman Buku:</h1><br>
     <p>Nama: $nama</p>
     <p>NISN: $nisn</p>
     <p>Kelas: $kelas</p>
     <p>Jenis Buku: $Jb</p>
     <p>Judul Buku: $jdl</p>
     <p>Jumlah Buku: $jml</p>
     <p>Kode Buku: $k</p>
     <p>Tanggal Pinjam: $tp</p>
     <p>Tanggal Kembali: $tk</p>
        </div>";
    echo "<footer><i><b>Segala bentuk kehilangan harus dipertanggung jawabkan</footer>";
    } 
?>
</body>
</html>