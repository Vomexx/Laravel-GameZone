<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AddProductController
{
    public function add_product(){
        return view('add_product');
    }

    public function img(Request $request){
        $img  = $request->file('image'); //получаем картинку
        $typeImg = $img->extension(); //получаем разрешение

        $uniqName = Str::uuid(); //создаём уникальное имя
        $nameImg = $uniqName.'.'.$typeImg; //соеденяем новое имя и разрешение

        $path = 'img/'; //создаём путь до папки где лежат фото

        $img->move(public_path($path), $nameImg); //сохраняем картинку по нашему пути

        DB::table('products')->insert([ // записываем в бд
            'name' => $request->name_product,
            'image' =>  $path . $nameImg,
            'description' => $request->description,
            'price' => $request->price,
            'category' => $request->category,
            'year' => $request->year,
            'country' => $request->country,
            'model' => $request->model,
            'in_stock' => $request->in_stock,
            'created_at' => $request->created_at,

        ]);

        return redirect(url()->previous())->with(['msg' => 'Товар добавлен']); //возращаем сообщение о успехе

    }
}
