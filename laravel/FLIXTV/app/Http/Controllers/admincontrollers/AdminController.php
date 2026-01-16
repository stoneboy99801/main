<?php

namespace App\Http\Controllers\admincontrollers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminController extends Controller
{
   public function dashfun(){
      return view('admin/dashboard');
   }
 public function catalogfun(){
    return view('admin/catalog');
 }
  public function addfun(){
    return view('admin/add-item');
 }
  public function editfun(){
    return view('admin/edit-user');
 }
  public function signinfun(){
    return view('admin/signin');
 }
  public function signupfun(){
    return view('admin/signup');
 }
  public function usersfun(){
    return view('admin/users');
 }
  public function commentfun(){
    return view('admin/comments');
 }
  public function reviewfun(){
    return view('admin/reviews');
 }
}
