<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{

    //
    public function userRegister(Request $request){
        try{
            $rules = [
                'name'=>'string | required',
                "phone"=>"required | min:10 | max:10",
                'email'=>"required | max:100",
                'password'=>"required | min:8",
                "created_by",
                "updated_by"
            ];
            $validator = Validator::make($request->all(), $rules);
            if ($validator->fails()){
                return response()->json(["success"=> false,"message"=> $validator->errors()],422);
            }
            $check = User::where("email",'=', $request->email)->first();
            if($check){
                return response()->json(['success'=> false,'message'=> 'Email is already in use'],409);
            }
            $request->password = Hash::make($request->password);
            $user = User::create($request->only('name','phone','email','password'));
            $user->created_by = $user->id;
            $user->updated_by = $user->id;
            $user->save();

            return response()->json(["success"=> true,"message"=> "Welecome to Our Website $user->name","data"=>$user->only(['name','email','phone','email','role'])]);
        } catch (\Exception $e) {
            return response()->json(["success"=> false,"message"=> $e->getMessage(),"error"=>$e->getMessage()],500);
        }
    }

    public function userLogin(Request $request){
        try{
            $rules = [
                "email"=> "required | string | max:100",
                "password"=> "required | string | min:8"
            ];
            $validator = Validator::make($request->all(), $rules,[
                "password.min"=>"Invalid Password"
            ]);
            if ($validator->fails()){
                return response()->json(["success"=> false,"message"=> $validator->errors()],422);
            }

            $user = User::where("email",'=',$request->email)->first();

            if($user){
                if(Hash::check($request->password, $user->password)){
                    if (! $token = auth()->attempt($request->only('email', 'password'))) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Invalid credentials'
                        ], 401);
                    }

                    // return $this->respondWithToken($token);
                    return response()->json(['success'=> true,'message'=> 'Logined Successfully','data'=>[
                        'token'=> $this->respondWithToken($token),
                        'user'=> $user->only(['name','email','phone','email','role']),
                    ]]);
                }
                return response()->json(['success'=> false,'message'=> 'Invalid Password','data'=>[]],401);
            }
            return response()->json(['success'=> false,'message'=> 'Invalid E-mail Address User Not Found With This E-mail I\'d',"data"=>[]],401);
        } catch (\Exception $e) {
            return response()->json(["success"=> false,"message"=> $e->getMessage(),"error"=>$e->getMessage()],500);
        }
    }

    /**
     * Get the authenticated User.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function me()
    {
        return response()->json(auth()->user());
    }

    /**
     * Log the user out (Invalidate the token).
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function logout()
    {
        auth()->logout();

        return response()->json(['success'=> true,'message' => 'Successfully logged out']);
    }

    /**
     * Refresh a token.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function refresh()
    {
        return $this->respondWithToken(auth()->refresh());
    }

    /**
     * Get the token array structure.
     *
     * @param  string $token
     *
     * @return \Illuminate\Http\JsonResponse
     */
    protected function respondWithToken($token)
    {
        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth()->factory()->getTTL() * 60,
            // 'user' => auth()->user()->makeHidden(["email_verified_at","created_by","updated_by","is_deleted","deleted_at","created_at","updated_at"]),
        ]);
    }
}
