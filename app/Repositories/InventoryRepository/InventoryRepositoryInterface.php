<?php

namespace App\Repositories\InventoryRepository;

use App\Models\Inventory;
use App\Models\Order;

interface InventoryRepositoryInterface
{
  public function getBySku(string $sku): ?Inventory;
  public function reserve(Inventory $inventory, Order $order): ?Inventory;
}