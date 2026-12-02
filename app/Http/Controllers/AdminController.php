<?php

namespace App\Http\Controllers;

class AdminController extends Controller
{
   public function index()
{
    return view('admin.dashboard');
}

public function secret()
{
    return "<h1 style='color:red;text-align:center'>🔥 HALAMAN RAHASIA ADMIN 🔥</h1>";
}
}
