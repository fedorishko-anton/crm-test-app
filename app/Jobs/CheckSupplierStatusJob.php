<?php

namespace App\Jobs;

use App\Models\Order;
use App\Services\SupplierService;
use App\States\Order\Failed;
use App\States\Order\Reserved;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class CheckSupplierStatusJob implements ShouldQueue
{
    use Queueable;
  
    public int $tries = 3;
    /**
     * Create a new job instance.
     */
    public function __construct(
      public Order $order,
    ) {}

    /**
     * Execute the job.
     */
    public function handle(SupplierService $supplier): void
    {
      $response = $supplier->checkStatus($this->order->supplier_ref);

      match ($response['status']) {
        'ok'      => $this->order->status->transitionTo(Reserved::class),
        'fail'    =>  $this->order->status->transitionTo(Failed::class),
        'delayed' => $this->retryOrFail(),
      };
    }
  
  private function retryOrFail(): void
  {
    if ($this->attempts() >= 3) {
      $this->order->status->transitionTo(Failed::class);
      
      return;
    }
    
    $this->release(15);
  }
  
  public function failed(\Throwable $e)
  {
    \Log::error('Supplier status job failed', [
      'error' => $e->getMessage()
    ]);
  }
}
