<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreProduct;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function creatProduct(StoreProduct $request)
    {
        $validateData = $request->validated();
        $product = Product::create($validateData);
        return response()->json(['message'=>'Product has been added successfully','data'=>new ProductResource($product)],201);
    }
    public function index()
    {
         $Products = Product::all();
         return response()->json(['message'=>'Retrieve all products successfully','data'=>ProductResource::collection($Products)],200);
    }
    public function updateProduct(Request $request  , $id)
    {
        $product = Product::find($id);
        if($product == null)
        {
            return response()->json(['message'=>'product not found'],404);
        }
        $name_product = $request->name;
        $product->update([
            'name'=>$name_product
        ]);
        return response()->json(['message'=>'product has been updated successfully','data'=>new ProductResource($product)],200);
    }
    public function deleteProduct($id)
    {
        $product = Product::find($id);
        if($product == null)
        {
            return response()->json(['message'=>'product not found'],404);
        }
        $product->delete();
        return response()->json(['message'=>'product has been deleted successfully'],200);
    }
}

