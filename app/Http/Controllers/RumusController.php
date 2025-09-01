<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RumusController extends Controller
{
    public function index()
    {
        return view('bangun_ruang');
    }
    public function kubus()
    {
        return view(view: 'kubus');
    }

    public function storeKubus(Request $request)
    {
        $sisi = $request->sisi;

        $volume = $sisi * $sisi * $sisi;
        $luas = 6 * ($sisi * $sisi);
        return view('kubus', compact('volume', 'luas'));
    }

    public function balok()
    {
        return view(view: 'balok');
    }

    public function storeBalok(Request $request)
    {
        $panjang = $request->panjang;
        $lebar = $request->lebar;
        $tinggi = $request->tinggi;

        $volume = $panjang * $lebar * $tinggi;
        $luas = 2 * ($panjang * $lebar + $panjang * $tinggi + $lebar * $tinggi);
        return view('balok', compact('volume', 'luas'));
    }

    public function tabung()
    {
        return view(view: 'tabung');
    }

    public function storeTabung(Request $request)
    {
        $jari_jari = $request->jari_jari;
        $tinggi = $request->tinggi;

        $volume = 3.14 * ($jari_jari * $jari_jari) * $tinggi;
        $luas = 2 * 3.14 * $jari_jari * ($jari_jari + $tinggi);
        return view('tabung', compact('volume', 'luas'));
    }

    public function bola()
    {
        return view('bola');
    }

    public function storeBola(Request $request)
    {
        $jari_jari = $request->jari_jari;

        $volume = (4/3) * 3.14 * ($jari_jari * $jari_jari * $jari_jari);
        $luas = 4 * 3.14 * ($jari_jari * $jari_jari);
        return view('bola', compact('volume', 'luas'));
    }

    public function limas()
    {
        return view('limas');
    }

    public function storeLimas(Request $request)
    {
        $alas = $request->alas;
        $tinggi = $request->tinggi;

        $volume = (1/3) * $alas * $tinggi;
        $luas = $alas + 3 * sqrt(($alas * $alas) + ($tinggi * $tinggi));
        return view('limas', compact('volume', 'luas'));
    }


}
