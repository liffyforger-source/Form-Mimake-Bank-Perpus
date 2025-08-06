<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mimake</title>
    <style>
        input{
            width:150px;
        }
    
        .hasil{
            border:1px solid grey;
            width: 488.5px;
            height:auto;
            padding-left:10px;
            margin-top:20px;
            margin-left:31.3%;
        }
    </style>
</head>
<body>
    <div style="display:flex; justify-content:center; align-item:center;">
        <div style="text-align:center;padding-top:7px; background-color:grey; color:white; width:500px; height:auto;">
            <h2>Supplier Barang</h2>

            <form method="POST">
                <label>Nama Supplier :</label>
                <br>
                <input type="text" name="NS" required>
                <br><br>
                <label>Nomor Telp. :</label>
                <br>
                <input type="number" name="NT" required>
                <br><br>
                <label>Alamat :</label>
                <br>
                <input type="text" name="alamat" required>
                <br><br>
                <label>Nama Barang :</label>
                <br>
                <input type="text" name="NM" required>
                <br><br>
                <label>Jumlah Barang/dus : </label>
                <br>
                <input type="number" name="JB" required>
                <br><br>
                <label>Harga Barang/dus : </label>
                <br>
                <input type="number" name="HB" required>
                <br><br>
                <label>Tanggal Terima: </label>
                <br>
                <input type="date" name="Date" required>
                <br><br>
                <input type="submit" name="Input" value="Input">
            </form>
        </div>
    </div>
    <?php
    if (isset($_POST ['Input'])){
        $NS = $_POST['NS'];
        $NT = $_POST['NT'];
        $alamat = $_POST['alamat'];
        $NM = $_POST['NM'];
        $JB = $_POST['JB'];
        $Harga = $_POST['HB'];
        $Date = $_POST['Date'];

        

        echo "
        <div class='hasil'>
        <pre>Nama Supplier  = $NS</pre>
        <pre>Nomor Telp.    = $NT</pre>
        <pre>Alamat         = $alamat</pre>
        <pre>Nama Barang    = $NM </pre>
        <pre>Jumlah Barang  = $JB</pre>
        <pre>Harga Barang   = $Harga</pre>
        <pre>Tanggal Terima = $Date</pre>
        </div>";
    }
    ?>

</body>
</html>