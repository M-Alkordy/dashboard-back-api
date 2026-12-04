<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(Request $request) {
        $data = $request->validate([
            'email'=>'required|string',
            'password'=>'required|string',
        ]);
        $user = User::where('email' , $data['email'])->first();
        if (!$user || !Hash::check($data['password'],$user->password)) {
            return response(['msg'=>'incorrect email or password'],401);
        }
        $token = $user->createToken('apiToken')->plainTextToken;
        $userInfo = [
            'first_name' => $user->first_name,
            'last_name' => $user->last_name,
            'user_name' => $user->user_name,
            'email' => $user->email,
            'profile_image_url' => $user->image_url,
        ];
        return response(['user'=> $userInfo , "token" =>$token] , 201);
    }

    public function register(Request $request)
    {
        $validatedData = $request->validate([
            'first_name' => 'required|string|max:250',
            'last_name' => 'required|string|max:250',
            'user_name' => 'required|string|max:250',
            'email' => 'required|string|email:rfc,dns|max:250|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'profile_image' => 'nullable|image',
        ]);

        $user = new User;
        $user->first_name = $validatedData['first_name'];
        $user->last_name = $validatedData['last_name'];
        $user->user_name = $validatedData['user_name'];
        $user->email = $validatedData['email'];
        $user->password = Hash::make($validatedData['password']);
        if ($validatedData["profile_image"]) {
            $image = $validatedData["profile_image"];
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images') , $imageName);
            $user->profile_image = $imageName;
        }
        $user->save();

        $token = $user->createToken($validatedData['email'])->plainTextToken;

        $response = [
            'status' => 'success',
            'message' => 'User is created successfully.',
            'data' => [
                'token' => $token,
                'user' => $user,
            ],
        ];

        return response()->json($response, 201);
    }

    public function logout(Request $request) {
        auth()->user()->currentAccessToken()->delete();
        return response(["msg"=>"user logged out"]);
    }
}
