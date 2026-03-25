<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Http\Requests\OrderRequest;
use App\Models\Inventory;
use App\Repositories\OrderRepository\OrderRepositoryInterface;
use Illuminate\Http\Request;
use Spatie\ModelStates\Events\StateChanged;
use App\States\Order\Reserved;
use App\States\Order\Pending;
use Illuminate\Support\Facades\Http;


class OrderController extends Controller
{
  public function __construct(
    private OrderRepositoryInterface $orderRepository
  ){}

    public function store(OrderRequest $request)
    {
        $data = $request->all();
       
        $this->orderRepository->create($data);
    }
}
