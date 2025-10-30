<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
class ProductController extends Controller
{
    public function index(){
        return view("products");
    }
//    public function show(){
//     $products= Product::all();
// return view('view_products',compact('products'));
//    }

   public function dashboard_show()
   {
      $products= Product::all();
return view('dashboard',compact('products'));
   }
   
public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'price' => 'required|numeric',
        'image.*' => 'image|mimes:jpg,jpeg,png,webp|max:5048',
        'stock' => 'required|integer',
        
    ]);

    $imagePaths = [];
    if ($request->hasFile('image')) {
        foreach ($request->file('image') as $image) {
            $imagePaths[] = $image->store('products', 'public');
        }
    }

    Product::create([
        'name' => $request->name,
         'description' => $request->description,
       'price' => $request->price,
        'stock' => $request->stock,
        'image' => json_encode($imagePaths), 
       
        
    ]);

    return redirect()->route('product.show')->with('success', 'Product created successfully!');
}
public function edit()
{
    $products= product::all();
    return view('edit_product', compact('products'));
}

public function update(Request $request, Product $product)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'required|string',
        'price' => 'required|numeric|min:0',
        'stock' => 'required|integer|min:0',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5048',
    ]);

    $data = [
        'name' => $request->name,
        'description' => $request->description,
        'price' => $request->price,
        'stock' => $request->stock,
    ];

    if ($request->hasFile('image')) {
        if ($product->image && \Storage::disk('public')->exists($product->image)) {
            \Storage::disk('public')->delete($product->image);
        }
        $data['image'] = $request->file('image')->store('products', 'public');
    }

    $product->update($data);

    return response()->json([
        'status' => 'success',
        'message' => 'Product updated successfully!',
        'product' => $product
    ]);
}



public function destroy($id)
{
    $product = Product::findOrFail($id);
    $product->delete();

    return response()->json(['message' => 'Product deleted successfully!']);
}


}