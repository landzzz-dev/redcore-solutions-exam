<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;
use Illuminate\Support\Facades\DB;

class RoleController extends Controller
{
        public function index()
    {
        $data = Role::all();
        return response()->json([
            'status' => 'success',
            'data' => $data,
        ], 200);
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'role_name' => 'string|required|unique:roles,role_name',
            'description' => 'string|required'
        ]);

        try {
            DB::beginTransaction();
            Role::create($validated);
            DB::commit();
            return response()->json([
                'status' => 'success',
                'message' => 'New role successfully added.'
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
            'role_name' => 'string|required|unique:roles,role_name, ' . $id,
            'description' => 'string|required'
        ]);

        try {
            DB::beginTransaction();
            $user = Role::findOrFail($id);
            $user->update($validated);
            DB::commit();
            return response()->json([
                'status' => 'success',
                'message' => 'Role successfully updated.'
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
            $user = Role::findOrFail($id);
            $user->delete();
            DB::commit();
            return response()->json([
                'status' => 'success',
                'message' => 'Role successfully deleted.'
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
