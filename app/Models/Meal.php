<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Meal extends Model
{
    //making fillable fields
    protected $fillable = ['category_id','name','description','price','image'];

    // making Category function to make a many to one relationship between the two models to specify and link the category type of the meal
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
