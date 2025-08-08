<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mimake</title>
    <style>
        input{
            width: 400px;
            height:25px;
            font-size:15px;
        }
    
        .hasil{
            border:1px solid grey;
            width: 488.5px;
            height:auto;
            padding-left:10px;
            margin-top:20px;
            margin-left:28.8%;
            border-radius:20px;
        }
        table, th, td{
            border:1px solid black;
            border-collapse: collapse;
            text-align:center;
        }
        img {
            max-width: 50px;
        }

    </style>
</head>
<body>
    <div style="display:flex; justify-content:center; align-item:center;">
        <div style="text-align:center;padding-top:7px; background-color:grey; color:white; width:500px; height:auto; border-radius:20px; box-shadow:4px 4px 10px 0 rgba(0, 0, 0, 0.25);">
            <h2>Supplier Barang</h2>

            <form method="POST" enctype="multipart/form-data">
                <label class="BJBI">Banyak Jenis Barang :</label>
                <br>
                <input type="number" name="BJB" class="BJBI" value="<?php if(isset($_POST['BJB'])) echo ($_POST['BJB']); ?>" min="0" required>
                <br><br>
                
                <?php
                    if (isset($_POST ['Input'])){
                        echo "<label>Nama Supplier :</label>
                              <br>
                              <input type='text' name='NS' required>
                              <br><br>";

                        echo "<label>Nomor Telp. :</label>
                              <br>
                              <input type='number' name='NT' required>
                              <br><br>";

                        echo "<label>Alamat :</label>
                              <br>
                              <input type='text' name='alamat' required>
                              <br><br>";

                        $BJB = $_POST['BJB'];
                        $today = date('Y-m-d');
                        $no = 1;
                        while ($no <= $BJB){
                            echo "<h3>Barang ke-$no</h3>
                                  <label>Nama Barang ke-$no :</label>
                                  <br>
                                  <input type='text' name='NB$no' required>
                                  <br><br>
                                  <label>Kode Barang ke-$no : </label>
                                  <br>
                                  <input type='text' name='KB$no' required>
                                  <br><br>
                                  <label>Foto Barang ke-$no : </label>
                                  <br>
                                  <input type='file' name='FB$no' accept='image/*' required>
                                  <br><br>
                                  <label>Jumlah Barang/dus ke-$no : </label>
                                  <br>
                                  <input type='number' name='JB$no' min='0' required>
                                  <br><br>
                                  <label>Harga Barang/dus ke $no : </label>
                                  <br>
                                  <input type='number' name='HB$no' min='0' required>
                                  <br><br>
                                  <label>Tanggal Terima ke-$no: </label>
                                  <br>
                                  <input type='date' name='date$no' min='$today' required>
                                  <br><br>";
                            $no++;
                        }

                        echo "<input type='submit' name='Masuk' value='Masukan Data' style='margin-bottom:20px;'>";
                        echo "
                            <style>
                                .BJBL, .BJBI { display:none; }
                                .inp{
                                    display:none;
                                }
                            </style>";
                    }
                ?>

                <input type="submit" name="Input" value="Masukan" style="margin-bottom:30px;" class="inp">
            </form>
        </div>
    </div>

    <?php
        if (isset($_POST['Masuk'])) {
            echo "<div class='hasil'>";
            
            echo "<h3>Data Supplier:</h3>";

            $BJB = $_POST['BJB'];
            $nama_supplier = $_POST['NS'];
            $no_telp = $_POST['NT'];
            $alamat = $_POST['alamat'];

            echo "Nama Supplier: $nama_supplier<br>";
            echo "Nomor Telp: $no_telp<br>";
            echo "Alamat: $alamat<br><br>";

            echo "<h3>Data Barang:</h3>";

            echo "<table style='margin-bottom:20px; width:100%;'>
                    <tr>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Foto</th>
                        <th>Jumlah</th>
                        <th>Harga Barang</th>
                        <th>Tanggal Terima</th>
                    </tr>";

            $foto = "foto/";
            if (!is_dir($foto)) {
                mkdir($foto, 0777, true);
            }

            $no = 1;
            while ($no <= $BJB) {
                $nama_barang = $_POST["NB{$no}"];
                $kode_barang = $_POST["KB{$no}"];
                $jumlah_barang = $_POST["JB{$no}"];
                $harga_barang = $_POST["HB{$no}"];
                $tanggal_terima = $_POST["date{$no}"];

                $fileName = $_FILES["FB{$no}"]["name"];
                $fileTmp = $_FILES["FB{$no}"]["tmp_name"];
                $targetPath = $foto . basename($fileName);
                move_uploaded_file($fileTmp, $targetPath);

                echo "<tr>
                        <td>$kode_barang</td>
                        <td>$nama_barang</td>
                        <td><img src='$targetPath' alt='Foto Barang'></td>
                        <td>$jumlah_barang</td>
                        <td>$harga_barang</td>
                        <td>$tanggal_terima</td>
                    </tr>";

                $no++;
            }

            echo "</table>";
            echo "</div>";
        }
    ?>
</body>
</html>