<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class IndexController extends Controller
{
public function indexfun(){
    return view('index');
}
public function index2(){
    return view('index2');
}
public function index3(){
    return view('index3');
}
public function catalogfun(){
    return view('catalog');
}
public function categoryfun(){
    return view('category');
}
public function category2fun(){
    return view('category2');
}
public function detailsfun(){
    return view('details');
}
public function details2fun(){
    return view('details2');
}
public function details3fun(){
    return view('details3');
}
public function pricingfun(){
    return view('pricing');
}
public function livefun(){
    return view('live');
}
public function aboutfun(){
    return view('about');
}
public function profilefun(){
    return view('profile');
}
public function contactfun(){
    return view('contacts');
}
public function interviewfun(){
    return view('interview');
}
}
