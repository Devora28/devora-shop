<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Comment extends Model
{
    protected $table = 'comments';
    protected $primaryKey = 'id';
    protected $guarded = [];
    public function user(){
        return $this->belongsTo(User::class,'user_id');
    }
    public function product(){
        return $this->belongsTo(Product::class,'product_id');
    }
    public function children(){
        return $this->hasMany(Comment::class,'parent_id')->orderBy('created_at','DESC');
    }
    public function parent(){
        return $this->belongsTo(Comment::class,'parent_id');
    }
}
