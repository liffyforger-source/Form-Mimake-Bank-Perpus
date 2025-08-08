<?php
session_start(); //buat nyimpen data web
// saldo
if (!isset($_SESSION['saldo'])) {
    $_SESSION['saldo'] = 0;
}
// nyimpan
if (isset($_POST['simpan'])) {
    $jumlah = intval($_POST['jumlah']);
    if ($jumlah > 0) {
        $_SESSION['saldo'] += $jumlah;
        $_SESSION['notif'] = "Berhasil menyimpan Rp " . number_format($jumlah, 0, ',', '.');
    }
    header("Location: emini.php");
    exit();
}
// narik
if (isset($_POST['tarik'])) {
    $jumlah = intval($_POST['jumlah']);
    if ($jumlah > 0 && $jumlah <= $_SESSION['saldo']) {
        $_SESSION['notif'] = "!! Berhasil menarik Rp " . number_format($jumlah, 0, ',', '.');
        $_SESSION['saldo'] -= $jumlah;
    } else {
        $_SESSION['notif'] = "<span style='color:red'>!! - Gagal tarik. Saldo tidak cukup.</span>";
    }
    
    header("Location: emini.php");
    exit();
}
// tf
$notif = '';

if (isset($_POST['transfer'])) {
    $jumlah = intval($_POST['totaltf']);
    $norek = intval( $_POST['norek']);
    $penerima = htmlspecialchars($_POST['penerima']);
    $catatan = htmlspecialchars($_POST['catatan']);

    if ($jumlah > 0 && $jumlah <= $_SESSION['saldo']) {
        $_SESSION['saldo'] -= $jumlah;
        $notif = "Transfer berhasil Ke: <strong>$penerima</strong><br>Nomor Rekening: <strong>$norek</strong><br>Jumlah: Rp " . number_format($jumlah, 0, ',', '.') . "<br>Catatan: $catatan";
    } else {
        $notif = "<span style='color:red'>!! - Transfer gagal. Saldo tidak mencukupi.</span>";
    }
    $_SESSION['notif'] = $notif;
    header("Location: emini.php");
    exit();
}
// bust reset pesan notifikasi
if (isset($_SESSION['notif'])) {
    $notif = $_SESSION['notif'];
    unset($_SESSION['notif']);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>E-Bank Mini</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #eef2f3;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .ct {
            background-color: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            text-align: center;
            width: 400px;
        }
        input[type="number"], input[type="text"] {
            padding: 10px;
            width: 80%;
            margin-bottom: 10px;
        }
        input[type="submit"], button {
            padding: 10px 15px;
            margin: 5px;
            width: 42%;
            cursor: pointer;
        }
        .tf {
            margin-top: 30px;
        }
        .pesan {
            background-color: #dff0d8;
            color: #3c763d;
            padding: 10px;
            margin-top: 10px;
            border-radius: 8px;
        }
    </style>
</head>
<body>
<div class="ct">
    <h2>E-Bank Mini</h2>
    <p><strong>Nama:</strong>Ryo</p>
    <p><strong>No Rek:</strong>666969666</p>
    <p><strong>Saldo Anda:</strong> Rp <?= number_format($_SESSION['saldo'], 0, ',', '.') ?></p>
    <form method="post">
        <input type="number" name="jumlah" placeholder="Masukkan jumlah" required><br>
        <input type="submit" name="simpan" value="Simpan">
        <input type="submit" name="tarik" value="Tarik">
    </form>
    <div class="tf" id="transfer">
        <h3>Transfer Saldo</h3>
        <form method="post">
            <input type="text" name="penerima" placeholder="Nama penerima" required><br>
            <input type="number" name="norek" placeholder="Nomor Rekening Tujuan" required><br>
            <input type="number" name="totaltf" placeholder="Jumlah transfer" required><br>
            <input type="text" name="catatan" placeholder="Catatan transfer" required><br>
            <input type="submit" name="transfer" value="Transfer">
        </form>
        <?php if ($notif): ?>
            <div class="pesan"><?= $notif ?></div>
        <?php endif; ?>
    </div>
</div>
</body>
</html>
