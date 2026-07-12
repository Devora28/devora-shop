<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Post extends Model
{
    protected $table = 'posts';
    protected $primaryKey = 'id';
    protected $guarded = [];
    public function user(){
        return $this->belongsto(User::class,'author_id');
    }
    public function categories(){
        return $this->belongsToMany(PostCategory::class,'post_post_categories','post_id','category_id');
    }
}
