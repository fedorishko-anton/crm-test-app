<?php

namespace App\Repositories\OrderRepository;

use App\Models\Order;

class OrderRepository implements OrderRepositoryInterface
{

  public function create(array $data): ?Order
  {
      return Order::create($data);
  }
}
