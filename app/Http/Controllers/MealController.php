<?php

namespace App\Http\Controllers;

use App\Models\Meal;
use Illuminate\Http\Request;

use App\Models\Category;
// to store images
use Illuminate\Support\Facades\Storage;
class MealController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //display meals related with specific category
        $meals = Meal::with('category')->latest()->get();
         return view('meals.index', compact('meals'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //redirec to meals create page
        $categories = Category::all();
        return view('meals.create', compact('categories'));

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //store meals data
        // validate first
        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'price' => 'required|numeric',
            'category_id' => 'required|exists:categories,id',
            'image' => 'image|mimes:jpg,png,jpeg|max:2048',
            ]);
        // create
        // making a folder named storage in the public folder to store images uploded
        $image = $request->file('image')?->store('meals', 'public');
        Meal::create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'category_id' => $request->category_id,
            'image' => $image,
        ]);
        // flash msg
        session()->flash('success', 'Meal created successfully.');
        return redirect()->route('meals.index');

    }

    /**
     * Display the specified resource.
     */
    public function show(Meal $meal)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Meal $meal)
    {
        //go to update meals to edit it
        $categories = Category::all();
        return view('meals.edit', compact('meal', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Meal $meal)
    {
        //update specific meal
        // validate
        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'price' => 'required|numeric',
            'category_id' => 'required|exists:categories,id',
            'image' => 'image|mimes:jpg,png,jpeg|max:2048',
       ]);
       //check image first before updating it
       if ($request->hasFile('image')) {
        // detlete old image
        Storage::disk('public')->delete($meal->image);
        // add the new image after updating it
        $image = $request->file('image')->store('meals', 'public');
        $meal->image = $image;
        }
        // update other meals info
        $meal->update([
          'name' => $request->name,
          'description' => $request->description,
          'price' => $request->price,
          'category_id' => $request->category_id,
        ]);
        // flash msg
        session()->flash('success', 'Meal Updated successfully.');
        return redirect()->route('meals.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Meal $meal)
    {
        //delete meal
        // remove image first from the storage folder
        Storage::disk('public')->delete($meal->image);
        // then delete meal
        $meal->delete();
        // flash msg
        session()->flash('del', 'Meal deleted successfully.');
        return redirect()->route('meals.index');
    }
}
