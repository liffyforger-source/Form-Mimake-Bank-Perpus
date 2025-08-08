<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form peminjaman buku</title>
    <script>
    function updateJenis(){  //ketika judul buku dipilih maka form jenis buku akan terisi otomatis
        const jb= document.getElementById('judul_buku').value;
        const jenis= document.getElementById('jenis_buku');

        const jj= {
            'Matematika': 'Buku Pelajaran',
            'Dilan 1990': 'Fiksi',
            'Ensiklopedia Sains': 'Buku Nonfiksi',  
            'Kamus Besar Bahasa Indonesia': 'Kamus'
            
            
        };
        jenis.value = jj[jb] || '';        
    }
    function durasiPinjam() {
        const tp= document. getElementById('tanggal_pinjam').value;
        const tk= document.getElementById('tanggal_kembali').value;
        const durasi = document.getElementById('durasi');

        if (tp && tk) {
            const pinjam= new Date(tp);
            const kembali= new Date(tk);

            const sw= kembali - pinjam;  //selisih waktu dalam milidetik
            // menghitung durasi dalam hari
            const d= Math.ceil(sw / (1000 * 60 * 60 * 24));

            durasi.value= d >= 0? d + 'hari':"tangggal tidak valid";
        } else {
            durasi.value = '';
        }
    }
</script>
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
    .data {
        font-family: times new roman;
        color: #000000;
        text-align: left;
        margin-left: 425px;     
    }
    
    input, select, button {
        width: 100%;
        padding: 10px;
        margin: 5px 0;
        border: 1px solid #ccc;
        border-radius: 10px;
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
        border-radius: 100px;
    }
    table, tr, td {
        width: 500px;
        border-collapse: collapse;
        margin-top: 20px;
        border: 1px solid #ccc;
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
        <label>JUDUL BUKU:</label>
        <select name="judul_buku" id="judul_buku" required onchange="updateJenis()">
              <option value="">-- Pilih Judul Buku --</option>
              <option value="Matematika">Matematika</option>
              <option value="Dilan 1990">Dilan 1990</option>
              <option value="Ensiklopedia Sains">Ensiklopedia Sains</option>
              <option value="Kamus Besar Bahasa Indonesia">Kamus Besar Bahasa Indonesia</option>
        </select><br><br>

        <label>JENIS BUKU:</label>
        <input type="text" name="jenis_buku" id="jenis_buku" readonly required><br><br>

        <label>JUMLAH BUKU:</label>
        <input type="number" name="jumlah_buku" required><br><br>
        <label>TANGGAL PINJAM:</label>
        <input type="date" name="tanggal_pinjam" id="tanggal_pinjam"min="<?php echo date('Y-m-d'); ?>" required onchange="durasiPinjam()"><br><br>
        <label>TANGGAL KEMBALI:</label>
        <input type="date" name="tanggal_kembali" id="tanggal_kembali"  min="<?php echo date('Y-m-d', strtotime('+1day')); ?>" required onchange="durasiPinjam()"><br><br>
        <label>DURASI PINJAM:</label>
        <input type="text" name="durasi" id="durasi"readonly required><br><br>
        <label>Catatan: jika buku hilang saya siap mempertanggung jawabkannya.</label>
        <input type="checkbox" name="catatan" required>
        <br><br>
        <button type="submit" name="submit">Kirim</button><br>
        <br>
    </form>
    </div>
    <hr>
 <?php

   if (isset($_POST['submit'])) {
    // Ambil data dari form
    $nama = $_POST['nama'];
    $nisn = $_POST['nisn'];
    $kelas = $_POST['kelas'];
    $Jb = $_POST['jenis_buku'];
    $jdl = $_POST['judul_buku'];
    $jml = $_POST['jumlah_buku'];

    $tp = new DateTime($_POST['tanggal_pinjam']);
    $tk = new DateTime($_POST['tanggal_kembali']);
    $s = $tp->diff($tk)->days;

    // Output
    echo "<div class='data'>
        <table>
            <tr><td>Nama:</td><td>$nama</td></tr>
            <tr><td>NISN:</td><td>$nisn</td></tr>
            <tr><td>Kelas:</td><td>$kelas</td></tr>
            <tr><td>Judul Buku:</td><td>$jdl</td></tr>
            <tr><td>Jenis Buku:</td><td>$Jb</td></tr>
            <tr><td>Jumlah Buku:</td><td>$jml</td></tr>
            <tr><td>Tanggal Pinjam:</td><td>{$tp->format('Y-m-d')}</td></tr>
            <tr><td>Tanggal Kembali:</td><td>{$tk->format('Y-m-d')}</td></tr>
            <tr><td>Durasi Pinjam:</td><td>$s hari</td></tr>
        </table>
    </div>";
}

?>
</body>
</html>