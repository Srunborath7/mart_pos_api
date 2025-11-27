<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterUserRequest;
use App\Http\Requests\UpdateUserRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Traits\ApiResponseTrait;
class AuthController extends Controller
{
    use ApiResponseTrait;
    public function search(Request $req){
        $query = $req->query('q');
        $user = User::where('name','like',"%" . $query . "%")->get();
        return response()->json([
            'Query' => $query,
            'data' => $user,
            'message' => "Get user successfully!"
        ]);
    }
    public function register(RegisterUserRequest $req){
        
        $validated = $req->validated();
        $user = User::create($validated);

        return $this->successApiResponse($user, "User created successfully!", 201);
    }
    public function login(Request $req){
        $req->validate([
            "email" => "required|email",
            "password" => "required|string|min:6"
        ]);
        $user = User::where("email", $req->email)->first();
        if(!$user){
            return response()->json([
                "message" => "User not found!"
            ],404);
        };
        if(!Hash::check($req->password, $user->password)){
            return response()->json([
                "message" => "Incorrect password!"
            ],404);
        };
        $tokenResult = $user->createToken("authtoken");
        $token = $tokenResult->plainTextToken;

        $cookie = cookie(
            "auth_token",
            $token,
            60*24*7,
            "/",
            null,
            true,
            true,
            false,
            "Strict"
        );

        return response()->json([
            "user"=>$user,
            "token"=>$token,
            "message"=>"User login successfully!"
        ],200)->withCookie($cookie);

    }
    public function logout(Request $req){
        $req->user()->tokens()->delete();
        $cookie = Cookie::forget("auth_token");

        return response()->json([
            "message" => "User is logged out successfully!"
        ],200)->withCookie($cookie);
    }

    public function me(Request $req){
        $user = $req->user();

        return response()->json([
            "data"=>$user,
            "message" => "Get user successfully!"
        ],200);
    }
    public function index(Request $req){
        $user = User::get();
         return response()->json([
            "data"=>$user,
            "message" => "Get user successfully!"
        ],200);
    }
    public function destroy(Request $req, $id)
    {
        $user = User::find($id);
        if (!$user) {
            return response()->json([
                "message" => "User not found."
            ], 404);
        }
        $user->delete();

        return response()->json([
            "message" => "User deleted successfully."
        ]);
    }
    public function update(UpdateUserRequest $req, $id)
    {
        $user = User::find($id);

        if (!$user) {
            return response()->json(["message" => "User not found"], 404);
        }

        $validated = $req->validated();

        if (isset($validated["password"])) {
            if ($req->user()->role !== "admin") {
                return response()->json(["message" => "Only admin can change password!"], 403);
            }

            $validated["password"] = Hash::make($validated["password"]);
        }

        $user->update($validated);

        return response()->json([
            "message" => "User updated successfully!",
            "data" => $user
        ]);
    }
    public function updateProfile(Request $req)
{
    $user = $req->user();

    if (!$user) {
        return response()->json([
            'message' => 'Unauthorized!',
        ], 401);
    }

    $req->validate([
        'name'  => 'required|string|max:255',
        'email' => 'required|email|max:255|unique:users,email,' . $user->_id,
    ]);
    $user->update([
        'name'  => $req->name,
        'email' => $req->email,
    ]);

    return response()->json([
        'data' => $user,
        'message' => 'Profile updated successfully!',
    ], 200);
}


}
