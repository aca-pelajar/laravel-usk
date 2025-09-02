<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CalculatorController extends Controller
{
    public function ViewTambah(){
        $total = 0;
        return view('coba.tambah',compact('total'));
    }

    public function tambahAction(Request $request){
        $angka1 = $request ->angka1;
        $angka2 = $request ->angka2;
        $total = $angka1 + $angka2;
        return view('coba.tambah',compact('total'));
    }

    public function ViewKurang(){
        $total = 0;
        return view('coba.kurang',compact('total'));
    }

    public function kurangAction(Request $request){
        $angka1 = $request ->angka1;
        $angka2 = $request ->angka2;
        $total = $angka1 - $angka2;
        return view('coba.kurang',compact('total'));
    }

    public function ViewKali(){
        $total = 0;
        return view('coba.kali',compact('total'));
    }

    public function kaliAction(Request $request){
        $angka1 = $request ->angka1;
        $angka2 = $request ->angka2;
        $total = $angka1 * $angka2;
        return view('coba.kali',compact('total'));
    }

    public function ViewBagi(){
        $total = 0;
        return view('coba.bagi',compact('total'));
    }

    public function bagiAction(Request $request){
        $angka1 = $request ->angka1;
        $angka2 = $request ->angka2;

        if($angka1 == 0||$angka2 == 0){
            $total = 0;
    }
    else{
        $total = $angka1 / $angka2;
    }
    return view('coba.bagi',compact('total'));
    }
}
