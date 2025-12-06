<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $data['route'] = 'dashboard';
        return view('user.index',$data);
    }

    public function edit()
    {
        $data['route'] = 'dashboard';
        return view('user.edit',$data);
    }

    public function update()
    {
        $data['route'] = 'dashboard';
        return view('user.update',$data);
    }

    public function changePassword()
    {
        $data['route'] = 'dashboard';
        return view('index',$data);
    }
}
