<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfilesController extends Controller
{
    // Lihat profile milik user yang login
    public function show()
    {
        $profile = Profile::with(['user' => function ($q) {
                $q->select('id', 'name', 'email');
            }])
            ->where('user_id', Auth::user()->id)
            ->first();

        if (!$profile) {
            abort(404);
        }

        return response()->json($profile, 200);
    }

    // Buat atau update profile
    public function store(Request $request)
    {
        $this->validate($request, [
            'phone'   => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'bio'     => 'nullable|string',
        ]);

        $profile = Profile::updateOrCreate(
            ['user_id' => Auth::user()->id],
            $request->only(['phone', 'address', 'bio'])
        );

        return response()->json($profile, 200);
    }
}