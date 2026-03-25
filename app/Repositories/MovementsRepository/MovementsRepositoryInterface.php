<?php

namespace App\Repositories\MovementsRepository;

use App\Models\Movements;

interface MovementsRepositoryInterface
{
  public function saveStockMovements(int $id, string $status, int $qty): ?Movements;
}