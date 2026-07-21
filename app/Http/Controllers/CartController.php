<?php

namespace App\Http\Controllers;

use App\Models\Meal;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class CartController extends Controller
{
    //
public function add(Meal $meal){
 $cart = session()->get('cart', []);
 if (isset($cart[$meal->id])) {
 $cart[$meal->id]['quantity']++;
 } else {
 $cart[$meal->id] = [
 'name' => $meal->name,
 'price' => $meal->price,
 'quantity' => 1,
 ];
 }
 session()->put('cart', $cart);
 return redirect()->back()->with('success', 'Meal added to cart!');
 }// add
public function index()
{
$cart = session()->get('cart', []);
return view('public.cart', compact('cart'));
}// index
// Remove an item
public function remove($id)
{
$cart = session()->get('cart', []);
unset($cart[$id]);
session()->put('cart', $cart);
return redirect()->back()->with('del', 'Item removed.');
}// remove
// Clear entire cart
public function clear()
{
session()->forget('cart');
return redirect()->back()->with('success', 'Cart cleared.');
}// clear
}
