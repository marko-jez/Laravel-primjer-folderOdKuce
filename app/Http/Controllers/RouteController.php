<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RouteController extends Controller
{
    public function get() {
        return view('routesget');
    }

    public function post() {
        return 'POST';
    }

    public function getParams(string $id) {
        return "Ovo je vrijednost parametra proslijeđena /params ruti: {$id}";
    }

    public function getNeoParams(string $neobavezniParametar  = '') {
        return "Neobavezni parametar: {$neobavezniParametar}";
    }

    public function getZadatak() {
        return view('zadatakget');
    }

    public function postZadatak() {
        return "Uspješan POST";
    }
}
