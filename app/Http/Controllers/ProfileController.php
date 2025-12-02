<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'data' =>[
                'id' => $user->id,
                'forename' => $user->forename,
                'surname' => $user->surname,
                'email' => $user->email,
    ]
    ]);

    }
}
