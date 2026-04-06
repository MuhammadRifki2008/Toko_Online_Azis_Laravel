<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    //
    public function index(){
        if(isset($_GET['search'])){
            $data['categories'] = Category::where('name','like','%'.$_GET['search'].'%')->get();
        }else{
        $data['categories'] = Category::all();
        }
         return view('admin.category.index',$data);
    }

    public function create(){
        return view('admin.category.create');
    }

    public function destroy($id){
        $category = Category::findOrfail($id);
        $category->delete();

        return redirect()->route('admin.category.index')->with('succes', 'Category deleted successfuly');
    }

    public function update(Request $request, $id){
        $request->validate([
            'name' =>'required|unique::categories,name'.$id
        ]);

        $category = Category::findOrFail($id)
    }

    public function store (Request $request){
        $request->validate([
            'name' => 'required|unique:categories,name'
        ]);
        // $category = new Category();
        // $category->name = $request->name;
        // $category->save();

        Category::create([
            'name' => $request->name
        ]);

    

        return redirect()->route('admin.category.index')->with('success', 'Category created successfully.');
    }
}
