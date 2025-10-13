<?php
// Rumus luas segitiga: 1/2 × alas × tinggi

function luasSegitiga($alas, $tinggi) {
    return 0.5 * $alas * $tinggi;
}

// Cek apakah ada input dari POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $alas = $_POST['alas'];
    $tinggi = $_POST['tinggi'];

    echo "Alas segitiga: " . $alas . "<br>";
    echo "Tinggi segitiga: " . $tinggi . "<br>";
    echo "Luas segitiga: " . luasSegitiga($alas, $tinggi);
} else {
    ?>
    <form method="post" action="">
        <label>Masukkan alas:</label>
        <input type="number" name="alas" required><br><br>
        
        <label>Masukkan tinggi:</label>
        <input type="number" name="tinggi" required><br><br>
        
        <button type="submit">Hitung</button>
    </form>
    <?php
}
?>
echo "# tugas6" >> README.md
git init
git add .
git commit -m "first commit"
git branch -M main
git remote add origin git@github.com:delaaulia693/tugas6.git
git push -u origin main
