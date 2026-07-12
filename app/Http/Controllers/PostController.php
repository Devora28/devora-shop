<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Exception;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PostController extends Controller
{
    public function postDetails($id,$slug=null){
        $post = Post::with(['user','categories' => function ($q){
            $q->withCount('posts');
        }])->findOrFail($id);
        $viewKey = 'post_view_'.$post->id;
        if(!session()->has($viewKey)){
            $post->increment('views');
            session()->put($viewKey,now());
        }
        $hotPosts = Post::orderByDesc('views')->take(4)->get();
        $categoryIds = $post->categories->pluck('id');
        $relatedPosts = Post::with('user')->where('id','!=',$post->id)->whereHas('categories',function ($q) use ($categoryIds){
            $q->whereIn('post_categories.id',$categoryIds);
        })->take(8)->get();
        return Inertia::render('PostDetails',[
            'post'=>$post,
            'hotPosts'=>$hotPosts,
            'relatedPosts'=>$relatedPosts
        ]);
    }
}
