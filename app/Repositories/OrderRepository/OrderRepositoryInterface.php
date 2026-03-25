<?php

namespace App\Repositories\OrderRepository;

use App\Models\Order;

interface OrderRepositoryInterface
{
  public function create(array $data): ?Order;
}