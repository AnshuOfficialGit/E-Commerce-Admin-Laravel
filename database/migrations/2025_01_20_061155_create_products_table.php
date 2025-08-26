<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('unique_id')->nullable();
            $table->string('product_sku')->nullable();
            $table->longText('barcode_image')->nullable();
            $table->text('product_name')->nullable();
            $table->integer('stock_quantity')->nullable();
            $table->double('price')->nullable();
            $table->double('discount')->comment('%')->nullable();
            $table->double('tax')->comment('%')->nullable();
            $table->string('weight_type')->comment('KG or grams')->nullable();
            $table->string('weight')->nullable();
            $table->foreignId('brand_id')->nullable();
            $table->foreignId('category_id')->nullable()->constrained('categories')->onDelete('cascade');
            $table->longText('description')->nullable();
            $table->longText('additional_details')->nullable();
            $table->longText('meta_title')->nullable();
            $table->longText('meta_keywords')->nullable();
            $table->longText('meta_description')->nullable();
            $table->integer('status')->comment('0-in-active,1-active')->default(1);
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('cascade');
            $table->foreignId('updated_by')->nullable()->constrained('users')->onDelete('cascade');
            $table->foreignId('deleted_by')->nullable()->constrained('users')->onDelete('cascade');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
