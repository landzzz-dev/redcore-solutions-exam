<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index()
    {
        $data = User::all()->load('role');
        return response()->json([
            'status' => 'success',
            'data' => $data,
        ], 200);
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'string|required',
            'email_address' => [
                'required',
                'string',
                'email',
                'unique:users,email_address',
                'regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/'
            ],
            'nominated_password' => 'string|required|min:8',
            'confirmed_password' => 'string|required|min:8',
            'role_id' => 'required|integer',
        ]);

        try {
            DB::beginTransaction();
            User::create($validated);
            DB::commit();
            return response()->json([
                'status' => 'success',
                'message' => 'New user successfully added.'
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }


    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'full_name' => 'string|required',
            'email_address' => [
                'required',
                'string',
                'email',
                'unique:users,email_address,' . $id,
                'regex:/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/'
            ],
            'nominated_password' => 'string|required|min:8',
            'confirmed_password' => 'string|required|min:8',
            'role_id' => 'required|integer',
        ]);

        try {
            DB::beginTransaction();
            $user = User::findOrFail($id);
            $user->update($validated);
            DB::commit();
            return response()->json([
                'status' => 'success',
                'message' => 'User successfully updated.'
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function destroy($id)
    {
        try {
            DB::beginTransaction();
            $user = User::findOrFail($id);
            $user->delete();
            DB::commit();
            return response()->json([
                'status' => 'success',
                'message' => 'User successfully deleted.'
            ], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
