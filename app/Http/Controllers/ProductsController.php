<?php

namespace App\Http\Controllers;

use App\Models\Products;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Contracts\Encryption\DecryptException;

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
        $data['categories'] = Category::all();
        return view('admin.products.create', $data);
    }

    public function destroy($id){

        try {
            $id = Crypt::decrypt($id);
        } catch (DecryptException $e) {
            abort(404); 
        }

        $products = Products::findOrfail($id);
        $products->delete();

        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfuly');
    }

   public function edit($id){

        try {
            $id = Crypt::decrypt($id);
        } catch (DecryptException $e) {
            abort(404); 
        }

        $data['product'] = Products::findOrfail($id);
        $data['categories'] =Category::all();
        return view('admin.products.edit', $data);
    }

    public function update(Request $request, $id){
        try {
            $id = Crypt::decrypt($id);
        } catch (DecryptException $e) {
            abort(404); 
        }
        
        $request->validate([
            'name' => 'required|unique:products,name,'.$id,
            'price' => 'required|numeric',
            'stock' => 'required|numeric',
            'category_id' => 'required|exists:categories,id',
            'deskripsi' => 'nullable|string'
        ]);

        $products = Products::where('id', $id)->update([
            'name' => $request->name,
            'price' => $request->price,
            'stock' => $request->stock,
            'category_id' => $request->category_id,
            'deskripsi' => $request->deskripsi
        ]);

        return redirect()->route('admin.products.index')
            ->with('success', 'Data berhasil diupdate');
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
