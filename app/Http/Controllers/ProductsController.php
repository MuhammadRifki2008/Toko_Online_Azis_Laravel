<?php

namespace App\Http\Controllers;

use App\Models\Products;
use Illuminate\Http\Request;

class ProductsController extends Controller
{
    //
    public function index(){
        if(isset($_GET['search'])){
            $data['products'] = Products::where('name','like','%'.$_GET['search'].'%')->get();
        }else{
        $data['products'] = Products::all();
        }
         return view('admin.products.index',$data);
    }

    public function create(){
        return view('admin.products.create');
    }

    public function destroy($id){
        $products = Products::findOrfail($id);
        $products->delete();

        return redirect()->route('admin.products.index')->with('succes', 'Product deleted successfuly');
    }

    public function store (Request $request){
        $request->validate([
            'name' => 'required|unique:products,name',
            'price' => 'required|numeric',
            'stock' => 'required|numeric',
            'category_id' => 'required|numeric',
            'deskripsi' => 'required'
        ]);
        // $category = new Category();
        // $category->name = $request->name;
        // $category->save();

        Products::create([
            'name' => $request->name,
            'price' => $request->price,
            'stock' => $request->stock,
            'category_id' => $request->category_id,
            'deskripsi' => $request->deskripsi
        ]);

        return redirect()->route('admin.products.index')->with('success', 'products created successfully.');
    }
}
