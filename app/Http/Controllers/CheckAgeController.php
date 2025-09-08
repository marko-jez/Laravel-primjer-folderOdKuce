<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CheckAgeController extends Controller
{
    public function checkAge() {
        return "Osoba ima 18 godina";
    }
}
