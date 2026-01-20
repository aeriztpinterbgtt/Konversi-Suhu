<?php
include 'kalkulasi.php';
?>

<html>
    <head>
        <title>Konversi Suhu</title>
    </head>
    <body>
        <center><h1>Kalkulator Konversi Suhu | Aerizt Celinne Vichella</h1></center>
        <hr>

        <h2>Hasil Konversi :</h2>
        <hr>
        <p>Celcius : <?php echo $c; ?><span> °C</span></p>
        <p>Fahrenheit : <?php echo $f; ?><span> °F</span></p>
        <p>Kelvin : <?php echo $k; ?><span> °K</span></p>
        <p>Reamur : <?php echo $r; ?><span> °R</span></p>
        <hr>

        <h2>Masukkan Suhu yang Diketahui (Pastikan Tidak Semuanya Kosong)</h2>
        <hr>
        <form action="" method="get" >
        <label>Celcius : </label>
        <input type="number" name="c" step="any">
        <input type="submit" name="submit_c" value="Konversi Celcius">
        <hr>

        <label>Fahrenheit :</label>
        <input type="number" name="f" step="any">
        <input type="submit" name="submit_f" value="Konversi Fahrenheit">
        <hr>

        <label>Kelvin :</label>
        <input type="number" name="k" step="any">
        <input type="submit" name="submit_k" value="Konversi Kelvin">
        <hr>

        <label>Reamur :</label>
        <input type="number" name="r" step="any">
        <input type="submit" name="submit_r" value="Konversi Reamur">
    </form>

    <hr>
    <a href="index.php">
    <button>Bersihkan</button>
    </a>

    </body>
</html>
