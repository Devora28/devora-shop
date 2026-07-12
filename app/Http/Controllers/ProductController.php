<?php
namespace App\Http\Controllers;
use App\Models\Brand;
use App\Models\Comment;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Inertia\Inertia;
class ProductController extends Controller
{
    public function productDetails($id,$slug = null){
        $product = Product::with([
            'brand',
            'variants',
            'images',
            'categories',
        ])->findOrFail($id);
        $comments = Comment::where('product_id',$id)
            ->where('is_approved', 1)
            ->whereNull('parent_id')
            ->orderBy('created_at','DESC')
            ->with(['user','children'=> function ($q) {
                $q->where('is_approved', 1)->with('user');
            }])->paginate(5);
        $commentsCount = Comment::where('product_id',$id)->count();
        $relatedProducts = Product::where('category_id',$product->category_id)
            ->where('id','!=',$product->id)
            ->where('stock','!=',0)
            ->orderByRaw('brand_id = ? DESC',[$product->brand_id])
            ->take(8)
            ->get();
        $buyers = OrderItem::where('product_id', $product->id)
            ->whereHas('order',function ($q){
                $q->where('status', 'completed');
            })->with('order')->get()->pluck('order.user_id')->unique();
        if(request()->wantsJson()){
            return response()->json($comments);
        }
        return Inertia::render('ProductDetails', [
            'product' => $product,
            'relatedProducts' => $relatedProducts,
            'comments' => Inertia::merge($comments),
            'buyers' => $buyers,
            'commentsCount' => $commentsCount,
        ]);
    }
    public function submitComment(Request $request){
        $validator = Validator::make($request->all(),[
            'is_recommended' => 'nullable|boolean',
            'comment_body' => 'required|string|min:5|max:1500',
            'parent_id' => 'nullable|exists:comments,id',
            'product_id' => 'required|exists:products,id',
        ]);
        if($validator->fails()){
            return redirect()->back()->withInput()->withErrors($validator);
        }
        Comment::create([
            'user_id' => Auth::id(),
            'parent_id' => $request->parent_id,
            'product_id' => $request->product_id,
            'is_recommended' => $request->is_recommended,
            'content' => $request->comment_body,
        ]);
        return redirect()->back();
    }
    public function shopPage(Request $request,$section = null){
        $query = Product::query()->where('is_active',true);
        $brands = Brand::whereHas('products', function ($q) use ($section) {
            $q->where('is_active', true);
            if ($section === 'special-sale') {
                $q->where('is_special', true);
            }
        })->get();
        $sort = $request->sort;
        $filters = [
            'sort' => $request->sort,
            'isStock' => $request->boolean('isStock'),
            'lowStock' => $request->boolean('lowStock'),
            'brands' => $request->brands ? explode(',', $request->brands) : [],
        ];
        if($section){
            match ($section) {
                'special-sale' => $query->where('is_special',true),
                'wonders' => $query->where('is_feature',true),
                'amazing-offers' => $query->where('discount','>=',70)->orderBy('discount','DESC'),
                'scarce-stocks' => $query->where('stock','<=',10)->orderBy('created_at','DESC'),
                'gaming' => $query->where('slug','like','%گیمینگ%')
            };
        }
        if($filters['sort']){
            match ($sort) {
                'newest' => $query->latest(),
                'highest' => $query->orderBy('price','DESC'),
                'lowest' => $query->orderBy('price','ASC'),
                'top-sellers' => $query->orderBy('sold_count','DESC'),
            };
        }
        if($filters['isStock']) $query->where('stock','>',0);
        if($filters['lowStock']) $query->where('stock','<=',5)->orderByDesc('stock');
        if(!empty($filters['brands'])) $query->whereIn('brand_id',$filters['brands']);
        if ($request->filled('price')) {
            $query->whereBetween('price',[
                $request->price[0],
                $request->price[1]
            ]);
        }
        return Inertia::render('Shop',[
            'products' => $query->paginate(12),
            'filters' => $filters,
            'section' => $section,
            'brands' => $brands,
        ]);
    }
}
