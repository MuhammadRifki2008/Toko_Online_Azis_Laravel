<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\Encryption\DecryptException;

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
        $id = Crypt::decrypt($id);
        $category = Category::findOrfail($id);
        $category->delete();

        return redirect()->route('admin.category.index')->with('success', 'Category deleted successfuly');
    }

    public function update(Request $request, $id){
        try {
            $id = Crypt::decrypt($id);
        } catch (DecryptException $e) {
            abort(404); 
        }

        $category = Category::findOrfail($id);
        $category->update([
            'name' => $request->name
        ]);

        return redirect()->route('admin.category.index')
        ->with('success', 'Data berhasil diupdate');     
    }

    public function edit($id){

        try {
            $id = Crypt::decrypt($id);
        } catch (DecryptException $e) {
            abort(404); 
        }

        $data['category'] = Category::findOrfail($id);
        return view('admin.category.edit', $data);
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
