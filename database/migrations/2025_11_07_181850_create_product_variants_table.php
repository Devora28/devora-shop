<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
class CreateProductVariantsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_variants', function (Blueprint $table) {
            $table->id();
            $table->string('sku')->nullable();
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade')->onUpdate('cascade');
            $table->string('size')->nullable();
            $table->string('color_name')->nullable();
            $table->string('color_code',30)->nullable();
            $table->decimal('price',15,0)->nullable();
            $table->unsignedInteger('stock')->default(0);
            $table->unique(['product_id', 'color_name', 'size'], 'product_variant_unique');
            $table->index(['product_id', 'stock']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('product_variants');
    }
}
