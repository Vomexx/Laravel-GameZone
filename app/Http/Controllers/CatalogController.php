<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CatalogController extends Controller
{
    public function catalog(Request $request)
    {
        $query = DB::table('products')->where('in_stock', '>', 0);
        
        // Фильтрация по жанру (category)
        if ($request->filled('genre')) {
            $query->where('category', $request->genre);
        }
        
        // Фильтрация по платформе
        if ($request->filled('platform')) {
            $query->where('model', 'like', '%' . $request->platform . '%');
        }
        
        // Сортировка
        switch ($request->sort) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'newest':
                $query->orderBy('created_at', 'desc');
                break;
            default:
                $query->orderBy('created_at', 'desc');
        }
        
        $products = $query->get();
        
        // Получаем уникальные жанры для фильтра
        $genres = DB::table('products')
            ->select('category')
            ->distinct()
            ->orderBy('category')
            ->pluck('category');
        
        return view('catalog', [
            'products' => $products,
            'genres' => $genres
        ]);
    }
}
