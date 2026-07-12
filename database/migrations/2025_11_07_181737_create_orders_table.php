<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
class CreateOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade')->onUpdate('cascade');
            $table->enum('status',['pending','processing','shipped','completed','cancelled'])->default('pending');
            $table->decimal('total_price',15,0);
            $table->decimal('discount_amount',15,0)->default(0);
            $table->decimal('amount',15,0);
            $table->enum('payment_status',['unpaid','paid','refunded'])->default('unpaid');
            $table->foreignId('shipping_address_id')->nullable()->constrained('shipping_addresses')->onDelete('set null')->onUpdate('cascade');
            $table->string('authority')->nullable()->unique();
            $table->unsignedBigInteger('ref_id')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamp('paid_at')->nullable();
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
        Schema::dropIfExists('orders');
    }
}
