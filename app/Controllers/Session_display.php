<?php
namespace App\Controllers;

class Session_display extends BaseController
{
    public function index()  
    {
        return view('login');
    }
}
