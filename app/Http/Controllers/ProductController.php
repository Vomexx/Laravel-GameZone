<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ProductController extends Controller
{
    public function product($id){
        $card=DB::table('products')->Where('id',$id)->limit(1)->get();
        return view('product', ['card'=>$card]);
    }
}
