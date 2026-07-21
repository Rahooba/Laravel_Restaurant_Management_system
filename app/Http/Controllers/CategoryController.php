<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

use Illuminate\Support\Str;
class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //get all categories
        $categories = Category::latest()->get();
         return view('categories.index', compact('categories'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //create new category
        return view('categories.create');

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //store category
        // using name to create a slug as a copy of the name but starts wit small letter and the name starts with capital
        // validate
        $request->validate(['name' => 'required|unique:categories']);
        // create
           Category::create([
           'name' => $request->name,
           'slug' =>strtoupper(Str::slug($request->name)) ,
         ]);
        //  flash or success msg after creating the new category
       session()->flash('success', 'Category created successfully.');
       return redirect()->route('categories.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        //edit the category -. going to edit page
        return view('categories.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        //update specific category
        $request->validate([
          'name' => 'required|unique:categories,name,' . $category->id
          ]);
        //   update
     $category->update([
       'name' => $request->name,
       'slug' =>strtoupper(Str::slug($request->name)) ,
     ]);
    //  flash msg -> succes msg after updating
     session()->flash('success', 'Category Updated successfully.');
     return redirect('/categories');

}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        //delete specicfic category
        $category->delete();
          //  flash msg -> succes msg after deleting
        session()->flash('del', 'Category Deleted successfully.');
         return redirect()->route('categories.index');
    }
}
