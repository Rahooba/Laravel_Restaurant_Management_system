<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    //making fillable fields
    protected $fillable = ['name','slug'];

    // making Meals function to make a one to many relationship between the two models
    public function meals()
    {
        return $this->hasMany(Meal::class);
    }

 

}
