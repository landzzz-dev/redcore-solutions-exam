<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Inertia\Inertia;

class RegisterController extends Controller
{
    public function create()
    {
        return Inertia::render('Auth/Register');
    }


    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'string|required',
            'email_address' => 'string|required|unique:users,email_address',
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
                'message' => 'Your account successfully registered.'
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
