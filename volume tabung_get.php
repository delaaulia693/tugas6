<?php
// Rumus volume tabung: π × r² × t

function volumeTabung($r, $t) {
    return M_PI * $r * $r * $t;
}

// Cek apakah ada input dari GET
if (isset($_GET['r']) && isset($_GET['t'])) {
    $r = $_GET['r'];
    $t = $_GET['t'];

    echo "Jari-jari tabung: " . $r . "<br>";
    echo "Tinggi tabung: " . $t . "<br>";
    echo "Volume tabung: " . volumeTabung($r, $t);
} else {
    ?>
    <form method="get" action="">
        <label>Masukkan jari-jari:</label>
        <input type="number" name="r" required><br><br>

        <label>Masukkan tinggi:</label>
        <input type="number" name="t" required><br><br>
        
        <button type="submit">Hitung</button>
    </form>
    <?php
}
?>
