<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Inventory;
use Illuminate\Support\Facades\Http;

class SupplierService
{
  
  public function __construct()
  {
    $statuses = ['ok', 'fail', 'delayed'];
    
    Http::fake([
      'localhost:8000/api/supplier/reserve' => Http::response([
        'accepted' => true,
        'ref' => 'SUP-2024001',
      ], 200),
      'localhost:8000/api/supplier/status/*' => Http::response([
        'status' => $statuses[array_rand($statuses)],
      ], 200),
    ]);
  }
  
  public function reserve(Order $order, Inventory $stock)
  {
      $response = Http::retry(3, 200)
        ->post('localhost:8000/api/supplier/reserve', [ 'sku' => $stock->sku, 'qty' => $order->qty, ]
      );
      
      if ($response->failed()) {
        throw new \Exception('Supplier API error');
      }
      
      return $response->json();
  }
  
  
  public function checkStatus($ref)
  {
      $response = Http::retry(3, 200)->get("localhost:8000/api/supplier/status/$ref");
      
      if ($response->failed()) {
        throw new \Exception('Supplier API error');
      }
      
      return $response->json();
  }
}
