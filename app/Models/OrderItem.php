<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class OrderItem extends Model
{
    protected $primaryKey = 'id';
    protected $table = 'order_items';
    protected $guarded = [];
    public function order(){
        return $this->belongsTo(Order::class);
    }
    public function product(){
        return $this->belongsTo(Product::class,'product_id');
    }
    public function variant(){
        return $this->belongsTo(ProductVariant::class,'variant_id');
    }
}
