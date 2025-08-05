<?php
function HitungSisiMiring($alas, $tinggi) {
    $kuadrat = ($alas * $alas) + ($tinggi * $tinggi); 
    $sisimiring = sqrt($kuadrat); 
    return $sisimiring;
}
function HitungLuasSegitiga($alas, $tinggi) {
    $luas = 0.5 * $alas * $tinggi;
    return $luas;
}

function HitungKelilingSegitiga($alas, $tinggi) {
    $sisimiring = HitungSisiMiring($alas, $tinggi); 
    $keliling = $alas + $tinggi + $sisimiring; 
    return $keliling;
}

$alas = 5;
$tinggi = 2;
$sisimiring = HitungSisiMiring($alas, $tinggi);
echo "Sisi miring segitiga = " . $sisimiring;
echo "<br>";

$sisi=5;
$sisi=5;
$luasSegitiga = HitungLuasSegitiga($alas, $tinggi);
echo "Luas segitiga = " . $luasSegitiga;
echo "<br>";

$sisi1=5;
$sisi2=5;
$sisi3=5;
$kelilingSegitiga = HitungKelilingSegitiga($alas, $tinggi);
echo "Keliling segitiga = " . $kelilingSegitiga;
echo "<br>";
?>
