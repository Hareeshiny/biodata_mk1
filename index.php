
<!DOCTYPE html>
<html>
<head>
    <title>Borang Biodata Pelajar</title>

    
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

    input, textarea, select {
        width: 100%;
        padding: 10px;
        margin: 8px 0;
        box-sizing: border-box;
    }

    button {
        width: 100%;
        padding: 10px;
        background-color: #6C4CCF;
        color: white;
        border: none;
        cursor: pointer;
    }
</style>

</head>

<body>

<div class="container">

    <h2>Borang Biodata Pelajar</h2>

    <form action="proses.php" method="POST">

        Nama:
        <input type="text" name="nama" required>

        No. Matrik:
        <input type="text" name="matrik" required>

        Kelas:
        <input type="text" name="kelas" required>

        Jantina:
        <select name="jantina" required>
            <option value="">-- Pilih Jantina --</option>
            <option value="Lelaki">Lelaki</option>
            <option value="Perempuan">Perempuan</option>
        </select>

        No. Telefon:
        <input type="text" name="telefon" required>

        Alamat:
        <textarea name="alamat" required></textarea>

        <button type="submit">Hantar</button>

    </form>

</div>

</body>
</html>
