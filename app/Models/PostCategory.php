<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class PostCategory extends Model
{
    protected $table = 'post_categories';
    protected $guarded = [];
    public function posts(){
        return $this->belongsToMany(Post::class,'post_post_categories','category_id','post_id');
    }
}
