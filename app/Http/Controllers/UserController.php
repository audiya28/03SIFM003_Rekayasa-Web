<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Halaman admin "Data Users".
     * Datanya diambil lewat AJAX (DataTables) dari API: GET /api/users.
     */
    public function index(): View
    {
        if (! session('api_token') && Auth::check()) {
            /** @var User $user */
            $user = Auth::user();
            $user->tokens()->where('name', 'web_admin_token')->delete();
            session(['api_token' => $user->createToken('web_admin_token')->plainTextToken]);
        }

        return view('user.index');
    }
}
