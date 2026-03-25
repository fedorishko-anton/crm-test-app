<?php

namespace App\Models;

use App\States\Order\OrderState;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\ModelStates\HasStates;
use App\Observers\OrderObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Relations\HasOne;


#[ObservedBy([OrderObserver::class])]
class Order extends Model
{
    /** @use HasFactory<\Database\Factories\OrderFactory> */
    use HasFactory, HasStates;
  
  
  protected $casts = [
    'status' => OrderState::class,
  ];
  
  protected $fillable = ['sku', 'qty'];
  
  
  public function reservation(): HasOne
  {
    return $this->hasOne(Movements::class);
  }

}
