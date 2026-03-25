<?php

namespace App\Http\Controllers;

use App\Models\Inventory;

class InventoryController extends Controller
{
    public function __construct(
    ){}
  
    public function movements(Inventory $inventory)
    {
        return $inventory->movements()->get();
    }
}
