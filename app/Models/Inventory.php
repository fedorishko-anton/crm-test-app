<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Inventory extends Model
{
    use HasFactory;
  
    public function movements(): HasMany
    {
      return $this->hasMany(Movements::class);
    }
    
    public function canReserve(int $qty): bool
    {
      return $this->available_qty >= $qty;
    }
  
}
