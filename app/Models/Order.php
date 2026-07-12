<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Order extends Model
{
    protected $table = 'orders';
    protected $guarded = [];
    public function user(){
        return $this->belongsTo(User::class,'user_id');
    }
    public function payments(){
        return $this->hasMany(Payment::class,'order_id');
    }
    public function latestPayment(){
        return $this->hasOne(Payment::class,'order_id');
    }
    public function orderItems(){
        return $this->hasMany(OrderItem::class,'order_id');
    }
    public function shippingAddress(){
        return $this->belongsTo(ShippingAddress::class,'shipping_address_id');
    }
}
