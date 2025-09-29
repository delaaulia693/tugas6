<?php
// Rumus luas lingkaran: π × r²

function luasLingkaran($r) {
    return M_PI * $r * $r;
}

// Cek apakah ada input dari GET
if (isset($_GET['r'])) {
    $r = $_GET['r'];

    echo "Jari-jari lingkaran: " . $r . "<br>";
    echo "Luas lingkaran: " . luasLingkaran($r);
} else {
    ?>
    <form method="get" action="">
        <label>Masukkan jari-jari:</label>
        <input type="number" name="r" required><br><br>
        
        <button type="submit">Hitung</button>
    </form>
    <?php
}
?>
