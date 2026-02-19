<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NewController extends Controller
{
 public function home(){
     return view('home');
 }

 public function welcome(){
     return view('welcome');
 }
}
