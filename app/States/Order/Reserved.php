<?php

namespace App\States\Order;

use Spatie\ModelStates\Exceptions\InvalidConfig;
use Spatie\ModelStates\State;
use Spatie\ModelStates\StateConfig;

class Reserved extends OrderState
{
  protected static $name = 'reserved';
  
  
}