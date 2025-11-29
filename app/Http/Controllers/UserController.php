<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        return view('admin.usuario');
    }
    
    public function create()
    {
        return view('admin.Cadastro-de-Usuario');
    }

    public function edit(User $user)
    {
        return view('admin.Cadastro-de-Usuario', [
            'user' => $user,
        ]);
    }
}
