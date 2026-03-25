<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void
  {
    Schema::create('movements', function (Blueprint $table) {
      $table->id();
      $table->foreignId('inventory_id')->constrained()
        ->onUpdate('cascade')
        ->onDelete('cascade');;
      $table->foreignId('order_id')->constrained()
        ->onUpdate('cascade')
        ->onDelete('cascade');;
      $table->integer('qty');
      $table->timestamps();
    });
  }
  
  public function down(): void
  {
    Schema::dropIfExists('movements');
  }
};
