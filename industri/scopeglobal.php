<?php
    $nilai = 10; //global scope

    funcation myTest(){
        //menggunakan $nilai didalam fungsi ini akan menghasilkan error
        echo "<p>Variabell nilai didalam fungsi adallah: $nilai</p>";
    }
    myTest();

    echo "<p>Variabell nilai didalam fungsi adallah: $nilai</p>";
?>