<?php

namespace App\Http\Controllers;

use App\Services\OrderNumberGenerator;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function store(OrderNumberGenerator $orderNumberGenerator) {
        echo $orderNumberGenerator->generate();
    }
}
