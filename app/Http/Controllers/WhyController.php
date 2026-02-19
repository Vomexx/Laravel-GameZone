<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class WhyController extends Controller
{
    private function slide($id)
    {
        $products = DB::table('products')->where('created_at', '<', $id)

            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get();
            return $products;
    }
    public function why(){
        $products = DB::table('products')

            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get();
            $slides=$this->slide($products[2]->created_at);


        return view('why', ['products' => $products, 'slides'=>$slides]);
    }
}
