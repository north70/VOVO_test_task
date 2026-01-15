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
            $table->string('name')->unique();
            $table->decimal('price', 8, 2)->default(0.00);
            $table->foreignId('category_id')->references('id')->on('categories')->restrictOnDelete();
            $table->boolean('in_stock')->default(true);
            $table->float('rating', 2)->default(0);
            $table->timestamps();
        });

        DB::statement("ALTER TABLE products ADD CONSTRAINT rating_check CHECK (rating >= 0 AND rating <= 5)");
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
