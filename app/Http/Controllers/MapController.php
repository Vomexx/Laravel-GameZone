<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class MapController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['map']);
    }

    public function map()
    {
        return view('map');
    }

    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string'],
            'phone' => ['required', 'regex:/^(\+?[1-9]\d{1,14})$/'],
            'email' => ['required', 'email'],
            'message' => ['nullable', 'string']
        ], [
            'name.required' => 'Имя обязательно для заполнения!',
            'phone.required' => 'Телефон обязателен для заполнения!',
            'phone.regex' => 'Телефон введен в неправильном формате!',
            'email.email' => 'Некорректный E-mail!',
            'email.required' => 'E-mail обязателен для заполнения!'
        ]);
    }

    public function sendFeedback(Request $request)
    {
        $this->validator($request->all())->validate();

        if (auth()->check() && DB::table('feedback')->where('user_id', auth()->user()->id)->exists()) {
            return back()->withErrors(['message' => 'Отзыв уже существует']);
        }

        DB::table('feedback')->insert([
            'user_id' => auth()->check() ? auth()->user()->id : null,
            'name' => $request->name,
            'phone' => $request->phone,
            'email' => $request->email,
            'message' => $request->message ?: ''
        ]);

        return back()->with('success', 'Ваш отзыв успешно отправлен!');
    }
}
