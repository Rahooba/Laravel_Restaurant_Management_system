<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    //
    protected $fillable = [ 'order_id','meal_id', 'quantity', 'price',];
public function meal(){
return $this->belongsTo(Meal::class);
 }// meal
}
