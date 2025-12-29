<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function store(Request $request)
        {
        $user = new user();
        $user->create([
            'name' => $request['name'],
            'email' => $request['email'],
            'password' => bcrypt($request['password']),
        ]);

        // Redirect to a desired location with a success message
        return redirect()->route('registr')->with('success', 'Registration successful! You can now log in.');
    }

    public function del_user(Request $request)
    {
        $user = new User();
        $user = User::find($request->id);
        $user->delete();

        return redirect()->route('welcome')->with('success', 'User deleted successfully.');
    }
    public function login(Request $request)
    {
        $data =[
            'email' => $request->email,
            'password' => $request->password,

        ];
        if (Auth::attempt($data)) {
            return redirect('userdash');
        }else{
            return redirect()->route('registr')->with('error', 'كلمة مرورك مهي تمام يا وحش.');
        }
             // Redirect to a desired location with a success message
    }
}
