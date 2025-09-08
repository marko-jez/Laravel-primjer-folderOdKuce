<?php

namespace App\Services;

class OrderNumberGenerator {
  public function generate() : string {
    $randomNumber = rand(1000, 9999);
    return "Order: {$randomNumber}";
  }
}