<?php

namespace App\Repositories\MovementsRepository;

use App\Models\Inventory;
use App\Models\Movements;

class MovementsRepository implements MovementsRepositoryInterface

{

  public function saveStockMovements(int $id, string $status, int $qty): ?Movements
  {
    return Movements::create([
      "stock_id" =>$id,
      "status" =>$status,
      "qty" => $qty,
    ]);
  }
}
