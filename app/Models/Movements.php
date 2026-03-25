<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Movements extends Model
{
  protected $fillable = ['stock_id','order_id', 'status', 'qty'];
  
  
  public function stock(): BelongsTo
  {
    return $this->belongsTo(Inventory::class);
  }
  
  public function order(): BelongsTo
  {
    return $this->belongsTo(Order::class);
  }

}
