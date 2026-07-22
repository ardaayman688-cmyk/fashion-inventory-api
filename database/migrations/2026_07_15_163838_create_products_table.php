<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
  public function up(): void
{
    Schema::create('products', function (Blueprint $table) {

        $table->id();

        
        $table->json('name');

        
        $table->json('description')->nullable();

        
        $table->string('sku')->unique();

        
        $table->decimal('price',10,2);

        
        $table->decimal('discount',10,2)->default(0);

    
        $table->decimal('final_price',10,2);

        
        $table->decimal('cost_price',10,2);

        
        $table->integer('quantity');

        
        $table->integer('low_stock_quantity');

        
        $table->enum('status',[
            'active',
            'inactive'
        ])->default('active');


        
        $table->foreignId('category_id')
              ->constrained()
              ->cascadeOnDelete();


        
        $table->foreignId('supplier_id')
              ->constrained()
              ->cascadeOnDelete();


        $table->timestamps();

    });
}

    
     
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
