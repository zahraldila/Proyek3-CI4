<?php
namespace App\Controllers;

class Session_destroy extends BaseController
{
    public function index() // GET /logout
    {
        session()->destroy();
        return redirect()->to(site_url('login'))->with('success','Anda sudah logout.');
    }
}
