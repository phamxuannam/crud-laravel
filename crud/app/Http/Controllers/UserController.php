<?php

namespace App\Http\Controllers;

use App\Http\Requests\UserRequest;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    //getAll
    public function index()
    {
        $getAll = User::latest()->get();
        return response()->json([
            'success' => true,
            'message' => 'Get All',
            'data'    => UserResource::collection($getAll)
        ], 200);
    }

    //get by id
    public function show($id)
    {
        $user = User::find($id);
        return response()->json([
            'success' => true,
            'message' => 'Get All',
            'data'    => new UserResource($user)
        ], 200);
    }

    //save
    public function store(UserRequest $request)
    {
        $user = User::create([
            'name'  => $request->name,
            'email' => $request->email,
            'password' => $request->password
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Get All',
            'data'    => new UserResource($user)
        ], 201);
    }

    public function update($id, UserRequest $request)
    {
        $user = User::find($id);
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'user không tồn tại.',
                'data'    => null
            ]);
        }

        $data = [
            'name'  => $request->name,
            'password' => $request->password
        ];

        $user->update($data);

        return response()->json([
            'success' => true,
            'message' => 'updated.',
            'data'    => new UserResource($user)
        ], 200);
    }

    public function destroy($id)
    {
        $user = User::find($id);
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'user không tồn tại.',
                'data'    => null
            ]);
        }

        $user->delete();

        return response()->json([
            'success' => true,
            'message' => 'deleted',
            'data'    => null
        ], 200);
    }
}