<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use Storage;

class ProducController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $product = Product::latest()->get();
        $res = [
            'succes' => true,
            'data'   => $product,
            'massage'=> 'list Product'
        ];     
    }

    /**
     * Show the form for creating a new resource.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'price' => 'required|numeric',
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $product = new Product;
        $product->name = $request->name;
        $product->description = $request->description;
        $product->price = $request->price;
        //upload image
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products','public');
            $product->image = $path;
        }
        $product->save();

        //buat respons
        $res = [
            'succes' =>true,
            'data' => $product,
            'mesage' => 'Store Product',
        ];
        return response()->json($res, 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = Product::find($id);
        if (! $product) {
            return response()->json([
                'mesage' => 'Data Not Found',
            ], 404);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
   
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required',
            'description' => 'required',
            'price' => 'required|numeric',
            'image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $product = Product::find($id);
        $product->name = $request->name;
        $product->description = $request->description;
        $product->price = $request->price;
        //upload image
        if ($request->hasFile('image')) {
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            $path = $request->file('image')->store('product', 'public');
            $product->image = $path;
        }
        $product->save();

        //buat respons
        $res = [
            'succes' =>true,
            'data' => $product,
            'mesage' => 'Product Update Succesfully',
        ];
        return response()->json($res, 201);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
     $product = Product::find($id);
     if (! $product) {
        return response()->json([
            'mesage' => 'data not found',
        ], 404);
     }   

     if ($product->image && Storage::disk('public')->exists($product->image)) {
        Strorage::disk('public')->delete($product->image);
     }

     $product->delete();
     return response()->json([
        'succes' => true,
        'mesage' => 'Product deleted successfully',
     ], 200);
    }
}
