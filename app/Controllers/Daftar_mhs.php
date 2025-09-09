<?php
namespace App\Controllers;

use App\Models\MahasiswaModel;

class Daftar_mhs extends BaseController
{
    public function index()
    {
        $model = new MahasiswaModel();
        $data['biodata'] = $model->getMahasiswa(); 
        return view('mhsw', $data);
    }
}
