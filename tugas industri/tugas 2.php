<?php
$siswa = array(
    array(135410154, "Bima", "Teknik Kendaraan Ringan"),
    array(125610983, "Nisa", "Teknik Kendaraan Ringan"),
    array(135596948, "Pandu", "MultiMedia"),
    array(145293833, "Niken", "Teknik Komputer Dan Jaringan"),
);

for($row = 0; $row < 4; $row++) {
    echo "<p><b>Siswa Indexke-$row</b></p>";
    echo "<ul>";
    for($col = 1; $col < 3; $col++) {
        echo "<li>" . $siswa[$row][$col] . "</li>";
    }
    echo "</ul>";
}
?>
