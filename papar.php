
<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Paparan Biodata Pelajar</title>

    
<style>
    body {
        font-family: Arial;
        background-color: #EDE7F6;
    }

    .container {
        width: 400px;
        margin: 50px auto;
        background: #D1C4E9;
        padding: 25px;
        border-radius: 10px;
    }

    h2 {
        text-align: center;
        color: #30245A;
    }

    p {
        padding: 8px;
        border-bottom: 1px solid #B39DDB;
    }
</style>

</head>

<body>

<div class="container">

    <h2>Biodata Pelajar</h2>

    <p>Nama: <?php echo htmlspecialchars($_SESSION['nama']); ?></p>

    <p>No. Matrik: <?php echo htmlspecialchars($_SESSION['matrik']); ?></p>

    <p>Kelas: <?php echo htmlspecialchars($_SESSION['kelas']); ?></p>

    <p>Jantina: <?php echo htmlspecialchars($_SESSION['jantina']); ?></p>

    <p>No. Telefon: <?php echo htmlspecialchars($_SESSION['telefon']); ?></p>

    <p>Alamat: <?php echo htmlspecialchars($_SESSION['alamat']); ?></p>

</div>

</body>
</html>
