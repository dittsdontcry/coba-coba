<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class doktorController extends Controller
{
    public function doktor(){
        $arrdoktor = ["Radittya A","Moch Bayu A", "M Afdanu A.P"];
        return view ('doktor')->with('doktor',$arrdoktor);
    }
    public function pasien(){
        $arrpasien = ["Radittya A","Moch Bayu A", "M Afdanu A.P"];
        return view ('pasien')->with('pasien',$arrpasien);
    }
    public function tampil(){
        return view ('gambar');
    }
}
