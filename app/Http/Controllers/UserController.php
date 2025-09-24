<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return response()->json(["success" => true, "data" => $users], 200);
    }

    public function getById($id)
    {
        try {
            $user = User::find($id);

            if (!$user) {
                return response()->json(["success" => false, "data" => []], 404);
            } else {
                return response()->json(["success" => true, "data" => $user], 200);
            }
        } catch (\Exception $e) {
            return response()->json(["success" => false, "error" => $e->getMessage()], 500);
        }
    }

    public function store(Request $request)
    {
        try {
            $data = $request->validate([
                "name" => "required|string|max:255",
                "balance" => "required|numeric|min:0",
                "type" => "required|string",
            ]);

            $user = User::create($data);

            return response()->json(["success" => true, "data" => $user], 201);
        } catch (\Exception $e) {
            return response()->json(["success" => false, "error" => $e->getMessage()], 500);
        }
    }

    public function update(Request $request)
    {
        try {
            
            $data = $request->validate([
                "id" => "required|integer",
                "name" => "required|string|max:255",
                "balance" => "required|numeric|min:0",
                "type" => "required|string",
            ]);
            
            $user = User::findOrFail($request['id']);
            $user->update($data);

            return response()->json(["success" => true, "data" => $user], 200);

        } catch (\Exception $e) {
            return response()->json(["success" => false, "error" => $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        try {
            User::findOrFail($id);
            User::destroy($id);

            return response()->json(["success" => true], 200);
        } catch (\Exception $e) {
            return response()->json(["success" => false, "error" => $e->getMessage()], 500);
        }
    }
}
