<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
class CreateProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug');
            $table->text('description')->nullable();
            $table->string('description_short',255)->nullable();
            $table->foreignId('category_id')->nullable()->constrained('categories')->onDelete('set null')->onUpdate('cascade');
            $table->foreignId('brand_id')->nullable()->constrained('brands')->onDelete('set null')->onUpdate('cascade');
            $table->decimal('price',15,0)->nullable();
            $table->unsignedTinyInteger('discount')->default(0);
            $table->unsignedInteger('stock')->default(0);
            $table->string('sku')->nullable()->unique()->comment('شناسه انحصاری کالا');
            $table->enum('stock_status', ['in_stock', 'out_of_stock', 'pre_order', 'coming_soon'])->default('in_stock');
            $table->string('main_image')->nullable();
            $table->integer('view_count')->default(0);
            $table->integer('sold_count')->default(0);
            $table->boolean('is_active')->default(true);
            $table->boolean('is_special')->default(false);
            $table->boolean('is_feature')->default(false);
            $table->json('attributes')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->index(['is_active', 'published_at']);
            $table->index('price');
            $table->index('sku');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('products');
    }
}
