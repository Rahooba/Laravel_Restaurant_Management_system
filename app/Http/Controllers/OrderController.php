<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
class OrderController extends Controller
{
    public function index(){
 // Eager load items and meals for each order
 $orders = Order::with('items.meal')->latest()->get();
 return view('orders.index', compact('orders'));
 }
}
