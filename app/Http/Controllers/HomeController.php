<?php
namespace App\Http\Controllers;
use App\Models\Brand;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Post;
use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;
class HomeController extends Controller
{
    public function index(){
        $specialSale = Product::where('is_active',true)->where('is_special',true)->take(10)->get();
        $selectedWonders = Product::where('is_active',true)->where('is_feature',true)->orderBy('discount','DESC')->take(5)->get();
        $selectedWondersCount = Product::where('is_active',true)->where('is_feature',true)->count();
        $amazingOffers = Product::where('is_active',true)->where('discount','>=',70)->orderBy('discount','DESC')->take(10)->get();
        $scarceStocks = Product::where('is_active',true)->where('stock','<=',10)->orderBy('created_at','DESC')->take(10)->get();
        $brands = Brand::inRandomOrder()->take(10)->get();
        $auctions = Product::where('is_active',true)->whereBetween('discount',[50,80])->where('sold_count','>=',100)->where('stock','<=',50)->orderBy('sold_count','DESC')->take(18)->get();
        $gamingProducts = Product::where('is_active',true)->where('slug','like','%گیمینگ%')->inRandomOrder()->take(10)->get();
        $posts = Post::where('is_published',true)->with('user')->orderBy('created_at','DESC')->take(5)->get();
        return Inertia::render('Home',[
            'specialSale' => $specialSale,
            'selectedWonders' => $selectedWonders,
            'selectedWondersCount' => $selectedWondersCount,
            'amazingOffers' => $amazingOffers,
            'scarceStocks' => $scarceStocks,
            'brands' => $brands,
            'auctions' => $auctions,
            'gamingProducts' => $gamingProducts,
            'posts' => $posts,
        ]);
    }
    public function globalSearch(Request $request){
        $search = $request->q;
        if(!$search || $search == ''){
            return response()->json([]);
        }
        $products = Product::where('title','like',"%{$search}%")->inRandomOrder()->limit(10)->get();
        return response()->json($products);
    }
}
