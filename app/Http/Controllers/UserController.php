<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserController extends Controller
{
    public function login()
    {
        return view('login');
    }

    public function register()
    {
        return view('register');
    }
    public function saveUser(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|confirmed',

        ]);
        if ($validator->fails()) {

            return redirect()->route('employee.create')
                ->withErrors($validator)
                ->withInput();
        } else {
            $data['name'] = $request->name;
            $data['email'] = $request->email;
            $data['password'] = Hash::make($request->password);


            User::create($data);
            return redirect()->route('login');
        }
    }
    public function loginAction(Request $request)
    {
        $validator = Validator::make($request->all(), [
           
            'email' => 'required',
            'password' => 'required',

        ]);
           if ($validator->fails()) {
                return redirect()->route('login')
                ->withErrors($validator)
                ->withInput();
           } else {

               if (Auth::attempt($request->only('email', 'password'))) {
                 
                   return redirect()->route('post.index');
               }else {
                   return redirect()->route('login')->with('errormsg','Invalid Credential');
               }
           }

    }
}
