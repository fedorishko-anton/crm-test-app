<?php

namespace App\States\Order;

use Spatie\ModelStates\Exceptions\InvalidConfig;
use Spatie\ModelStates\State;
use Spatie\ModelStates\StateConfig;

class OrderState extends State
{
  /**
   * @return StateConfig
   * @throws InvalidConfig
   */
  public static function config(): StateConfig
  {
    return parent::config()
      ->default(Pending::class)
      ->allowTransition(Pending::class, Reserved::class)
      ->allowTransition(Pending::class, AwaitingRestock::class)
      ->allowTransition(AwaitingRestock::class, Reserved::class)
      ->allowTransition(AwaitingRestock::class, Failed::class);
  }
}