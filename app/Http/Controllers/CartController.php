<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CartController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
public function cart(){
   $cart=DB::table("cart")
       ->join('products','products.id','=','cart.product_id')
       ->where('user_id', Auth()->user()->id)
       ->where('cart.status', "active")
       ->get();

    return view('cart',['cart'=>$cart]);
}
public function add(Request $request){
        if(DB::table('cart')->where('user_id', Auth()->user()->id)->where('product_id', $request ->id)->exists()){
            return redirect(route('cart'));
        }
  DB::table('cart')->insert(['user_id' => Auth()->user()->id,'product_id' => $request ->id,'status' => 'active']);
  return redirect(route('cart'));
}

   public function remove(Request $request){
       DB::table('cart')->where('user_id', Auth()->user()->id)->where('product_id', $request->id)->delete();
       return redirect()->back();
   }
    public function remove_add(Request $request){
        DB::table('cart')->where('user_id', Auth()->user()->id)->delete();
        return redirect()->back();
    }
    public function add_order(){
        DB::table('order')->insert(['status' => 'active']);
        $order = DB::table('order')->orderBy('id', 'desc')->first();

        $cart_items = DB::table('cart')
            ->where('user_id', auth()->user()->id)
            ->where('cart.status', 'active')
            ->get();

        foreach($cart_items as $cart_item){
            DB::table('order_cart')->insert(['cart_id' => $cart_item->id, 'order_id' => $order->id]);
        }
        DB::table('cart')->where('user_id', auth()->user()->id)->update(['status' => 'passive']);


        return redirect()->back();
    }
}
