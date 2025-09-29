<?php
// Rumus volume kubus: sisi × sisi × sisi

function volumeKubus($sisi) {
    return $sisi * $sisi * $sisi;
}

// Cek apakah ada input dari POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sisi = $_POST['sisi'];

    echo "Sisi kubus: " . $sisi . "<br>";
    echo "Volume kubus: " . volumeKubus($sisi);
} else {
    ?>
    <form method="post" action="">
        <label>Masukkan sisi kubus:</label>
        <input type="number" name="sisi" required><br><br>
        
        <button type="submit">Hitung</button>
    </form>
    <?php
}
?>
