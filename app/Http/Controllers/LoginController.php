<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function dashboard()
    {
        return match (Auth::user()->role) {

            'admin_gudang' =>
                redirect('/dashboard/admin-gudang'),

            'admin_bengkel' =>
                redirect('/dashboard/admin-bengkel'),

            'owner' =>
                redirect('/dashboard/owner'),

            default =>
                abort(403, 'Anda tidak memiliki hak akses.'),

        };
    }
}
