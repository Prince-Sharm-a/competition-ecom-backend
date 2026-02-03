<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ProductsController extends Controller
{
    //
    public function addProduct(Request $request){
        try{
            $rules = [
                "vendor_id"=>"required",
                "category_id"=>"required",
                "name"=>"string | required",
                "slug"=>"string | required",
                "price"=>"required",
                "stock"=>"required",
                "description"=>"required",
                "images"=>"required | array | min:1",
                "discounts"=>""  
            ];
            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails()){
                return response()->json(['success'=> false,'message'=> $validator->errors()],422);
            }
            $product = Product::create($request->all());
            
            return response()->json(['success'=> true,'message'=> 'Product Added',"data"=>[
                "slug"=> $product->slug
            ]],201);
        } catch (\Exception $e) {
            return response()->json(["success"=> false,"message"=> $e->getMessage(),"error"=>$e->getMessage()],500);
        }
    }

    public function getProductByCategory(Request $request){
        try{
            $rules = [
                "category_id"=> "required | numeric",
            ];
            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails()){
                return response()->json(["success"=> false,"message"=> $validator->errors()],422);
            }
            $products = Product::where("category_id","=", $request->category_id)->paginate(env("PAGINATE",15));

            return response()->json(["success"=> true,"message"=> "","data"=>$products]);
        } catch (\Exception $e) {
            return response()->json(["success"=> false,"message"=> $e->getMessage(),"error"=>$e->getMessage()],500);
        }
    }

    public function getProductByVendorOrCategory(Request $request){
        try{
            $rules = [
                "vendor_id"=> "required | numeric",
                "category_id"=>"numeric"
            ];
            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails()){
                return response()->json(["success"=> false,"message"=> $validator->errors()],422);
            }

            $products = Product::where("category_id","=", $request->category_id)->where("vendor_id",'=',$request->vendor_id)->paginate(env("PAGINATE",15));

            return response()->json(["success"=> true,"message"=> "","data"=>$products]);
        }catch (\Exception $e) {
            return response()->json(["success"=> false,"message"=> $e->getMessage(),"error"=>$e->getMessage()],500);
        }
    }
    
    public function getProductByProductIdList(Request $request){
        try{
            $rules = [
                "product_id"=> "array | required",
            ];
            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails()){
                return response()->json(["success"=> false,"message"=> $validator->errors()],422);
            }

            $products = Product::whereIn("product_id", $request->product_id)->paginate(env("PAGINATE",15));

            return response()->json(["success"=> true,"message"=> "","data"=>$products]);
        } catch (\Exception $e) {
            return response()->json(["success"=> false,"message"=> $e->getMessage(),"error"=>$e->getMessage()],500);
        }
    }

    public function updateProductStock(Request $request){
        try{
            $rules = [
                "product_id"=> "numeric | required",
                "stock"=> "required"
            ];
            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails()){
                return response()->json(["success"=> false,"message"=> $validator->errors()],422);
            }

            $product = Product::where("id",'=', $request->product_id)->update(["stock"=>$request->stock]);

            return response()->json(["success"=> true,"message"=> "Stock Updated","data"=>[]]);
        } catch (\Exception $e) {
            return response()->json(["success"=> false,"message"=> $e->getMessage(),"error"=>$e->getMessage()],500);
        }
    }

    public function updateDiscount(Request $request){

    }
    
    public function updateProductRatings(Request $request){

    }

    public function addProductReview(Request $request){

    }
}
