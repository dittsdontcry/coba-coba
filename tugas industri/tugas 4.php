<?php
    function HitungSisiMiring($alas,$tinggi){
    $kuadrat=($alas*$tinggi)+($alas*$tinggi);
    $sisimiring=sqrt($kuadrat);
    return
    $sisimiring;
   }
   function HitungLuasPersegi($sisi){
   $luas=($sisi*$sisi);
   return $luas;
   }
   $alas=5;
   $tinggi=2;
   $sisimiring=HitungSisiMiring($alas,$tinggi);
   echo"sisi miring segitiga=".$sisimiring;
   echo "<br>";


   $sisi=5;
   $sisi=5;
   $luas=HitungLuasPersegi($sisi,$sisi);
   echo"Luas Persegi=".$luas;
   ?>