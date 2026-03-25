<?php

namespace App\Services;

use App\Jobs\CheckSupplierStatusJob;
use App\Models\Order;
use App\Repositories\InventoryRepository\InventoryRepositoryInterface;
use App\States\Order\{Reserved,AwaitingRestock};
use Illuminate\Support\Facades\DB;

class InventoryService
{
  public function __construct(
    private InventoryRepositoryInterface $inventoryRepository,
    private SupplierService              $supplierService,
  )
  {
  }
  public function reserve(Order $order): void
  {
    DB::transaction(function () use ($order) {
      
      $inventory = $this->inventoryRepository->getBySku($order->sku);

      if ($inventory->canReserve($order->qty)) {
        $this->inventoryRepository->reserve($inventory, $order);
        $order->status->transitionTo(Reserved::class);
        
        return;
      }
      
      $reserve = $this->supplierService->reserve($order,$inventory);
      $order->supplier_ref = $reserve['ref'];
      $order->status->transitionTo(AwaitingRestock::class);
      CheckSupplierStatusJob::dispatch($order)->delay(now()->addSeconds(15));
    });
  }
}
