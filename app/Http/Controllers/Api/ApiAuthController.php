<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class ApiAuthController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    public function register(Request $request){
        $validator = Validator::make($request->all(),[
            'id_level' => 'required',
            'id_majore' => 'required',
            'name' => 'required|string',
            'email' => 'required|email|string',
            'password' => 'required|string|min:8'
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()->first()
            ], 422);
        }
        $user = User::where('email', $request->email)->first();
        if($user){
            return response()->json([
                'status' => false,
                'message' => 'user udah ada'
            ]);
        }

        $user = User::create([
            'id_level' => $request->id_level,
            'id_majore' => $request->id_majore,
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password)
        ]);
        $token = $user->createToken('api_token')->plainTextToken;

        return response()->json([
            'status' => true,
            'message' => 'Registasi successful',
            'user' => $user,
            'token' => $token,
        ], 200);        
    }

    public function login(Request $request){
        $validator = Validator::make($request->all(), [
            'email' => ['required','string','email'],
            'password' => ['required','string']
        ]);
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation failed',
                'errors' => $validator->errors()->first()
            ], 422);
        }
        $user = User::where('email', $request->email)->first();
        if(!$user || !Hash::check($request->password, $user->password)){
            return response()->json([
                'status' => false,
                'message' => 'Email or Password is incorrect'
            ], 401);
        }
        if($user ->id_level != 2 && $user->id_level != 4){
            return response()->json([
                'status' => false,
                'message' => 'Akses ditolak'
            ], 403);
        }
        $token = $user->createToken('api_token')->plainTextToken;

        return response()->json([
            'status' => true,
            'message' => 'Login successful',
            'user' => $user,
            'token' => $token,
        ], 200);    
    }

    public function logout(Request $request){
        $request->user()->currentAccessToken()?->delete();

        return response()->json(
            ['message' => 'Logged Out']
        );
    }
    

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
