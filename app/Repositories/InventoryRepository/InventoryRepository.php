<?php

namespace App\Repositories\InventoryRepository;

use App\Models\Inventory;
use App\Models\Order;

class InventoryRepository implements InventoryRepositoryInterface
{

  public function getBySku(string $sku): ?Inventory
  {
      return Inventory::where('sku', $sku)
        ->lockForUpdate()
        ->firstOrFail();
  }
  
  public function reserve(Inventory $inventory, Order $order): ?Inventory
  {
    $inventory->available_qty -= $order->qty;
    
    $inventory->movements()->create([
      'qty' => $order->qty,
      'order_id' => $order->id,
    ]);
    
    $inventory->save();
    
    return $inventory;
  }
}
