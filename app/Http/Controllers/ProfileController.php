<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;

class ProfileController extends Controller
{
    private function sidebarData(){
        $user = auth()->user();
        return [
            'orders_count' => $user->orders()->count(),
            'addresses_count' => $user->addresses()->count(),
        ];
    }
    public function dashboard(){
        $user = auth()->user();
        return Inertia::render('Profile/Dashboard',[
            'sidebarData' => $this->sidebarData(),
            'stats' => [
                'current' => $user->orders()->where('status', 'pending')->count(),
                'completed' => $user->orders()->where('status', 'completed')->count(),
                'cancelled' => $user->orders()->where('status', 'cancelled')->count(),
            ],
            'latestOrders' => $user->orders()
                ->latest()
                ->take(2)
                ->get(),
        ]);
    }
    public function profileOrders(Request $request){
        $orders = Order::query()
            ->where('user_id',auth()->id())
            ->when($request->filled('status'),function ($query) use ($request){
                $query->where('status', $request->status);
            })
            ->latest()
            ->paginate(3);
        if($request->expectsJson()) return response()->json($orders);
        return Inertia::render('Profile/Orders',[
            'sidebarData' => $this->sidebarData(),
            'orders' => $orders,
            ]);
    }
    public function orderDetails($id){
        $order = auth()->user()->orders()->with(['shippingAddress','orderItems.product','orderItems.variant'])->findOrFail($id);
        return Inertia::render('Profile/OrderDetails',[
            'sidebarData' => $this->sidebarData(),
            'order' => $order
        ]);
    }
    public function editUserAddress(Request $request,$id){
        $address = auth()->user()->addresses()->findOrFail($id);
        $validated = $request->validate([
            'first_name' => 'required|string|min:3|max:150',
            'last_name' => 'required|string|min:3|max:150',
            'mobile' => ['required','string','regex:/^(\+98|0098|98|0)?9\d{9}$/',],
            'national_code' => ['required','digits:10','not_regex:/^(\d)\1{9}$/',],
            'address' => 'required|string|min:10|max:255',
            'state' => 'required|string|min:2|max:100',
            'city' => 'required|string|min:2|max:100',
            'plaque' => 'required|string|max:20',
            'unit' => 'required|string|max:20',
            'postal_code' => 'required|digits:10',
        ]);
        $validated['mobile'] = normalizeMobile($validated['mobile']);
        $address->update($validated);
        session()->forget('checkout_address_id');
        return back();
    }
    public function deleteUserAddress($id){
        $address = auth()->user()->addresses()->findOrFail($id);
        $address->delete();
        session()->forget('checkout_address_id');
        return back();
    }
    public function createUserAddress(Request $request){
        $validated = $request->validate([
            'first_name'    => 'required|string|min:3|max:150',
            'last_name'     => 'required|string|min:3|max:150',
            'mobile'        => ['required', 'string', 'regex:/^(\+98|0098|98|0)?9\d{9}$/'],
            'national_code' => ['required', 'digits:10', 'not_regex:/^(\d)\1{9}$/'],
            'address'       => 'required|string|min:10|max:255',
            'state'         => 'required|string|min:2|max:100',
            'city'          => 'required|string|min:2|max:100',
            'plaque'        => 'required|string|max:20',
            'unit'          => 'required|string|max:20',
            'postal_code'   => 'required|digits:10',
        ]);
        $validated['mobile'] = normalizeMobile($validated['mobile']);
        auth()->user()->addresses()->create($validated);
        session()->forget('checkout_address_id');
        return back();
    }
    public function profileEditPage(){
        return Inertia::render('Profile/ProfileEdit',['sidebarData' => $this->sidebarData()]);
    }
    public function editFullName(Request $request){
        $validated = $request->validate([
            'first_name' => 'required|string|min:3|max:150',
            'last_name' => 'required|string|min:3|max:150',
        ]);
        auth()->user()->update($validated);
        return back();
    }
    public function editNationalCode(Request $request){
        $validated = $request->validate([
            'national_code' => ['required', 'digits:10', 'not_regex:/^(\d)\1{9}$/'],
        ]);
        auth()->user()->update($validated);
        return back();
    }
    public function editMobile(Request $request){
        $validated = $request->validate([
            'mobile' => ['required', 'string', 'regex:/^(\+98|0098|98|0)?9\d{9}$/'],
        ]);
        $validated['mobile'] = normalizeMobile($validated['mobile']);
        auth()->user()->update($validated);
        return back();
    }
    public function editPassword(Request $request){
        $validated = $request->validate([
            'password' => 'required|min:8|max:255|confirmed',
        ]);
        $validated['password'] = Hash::make($validated['password']);
        auth()->user()->update($validated);
        return back();
    }
}
