<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class featuresController extends Controller
{
    //
    public function generateJWTtoken($payoad){
        try{
            
        } catch(\Exception $e){
            return response()->json(['success'=> false,'message'=> $e->getMessage(),"error"=> $e->getMessage()],500);
        }
    }
}
