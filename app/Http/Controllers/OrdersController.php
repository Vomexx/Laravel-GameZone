<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrdersController extends Controller
{
 public function orders(){
     $orders = DB::table('order')->get();

     foreach($orders as $order){

         $order->product = DB::table('products')
             ->select(
                 'users.name AS u_name',
                 'products.name AS p_name',
                 'cart.count AS quantity'
             )
             ->join('cart', 'products.id', '=', 'cart.product_id')
             ->join('order_cart', 'cart.id', '=', 'order_cart.cart_id')
             ->join('order', 'order.id', '=', 'order_cart.order_id')
             ->join('users', 'cart.user_id', '=', 'users.id')

             ->where('order_cart.order_id', $order->id)->get();
     }

     return view('orders', compact('orders'));
 }



}
