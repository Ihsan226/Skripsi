<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Dashboard - Dimsum Yummyy'
        ];
        return view('dashboard/index', $data);
    }

    public function login()
    {
        return view('auth/login');
    }
}