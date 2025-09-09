<?php
namespace App\Controllers;

use App\Models\MahasiswaModel;

class Template extends BaseController
{
    // helper kecil untuk menyuntik subview ke layout
    private function render(string $subview, array $data = [])
    {
        $data['content'] = view($subview, $data);
        return view('template', $data); 
    }

    public function home()
    {
        return $this->render('home');
    }

    public function mhsw()
    {
        $rows = (new MahasiswaModel())->allRows();
        return $this->render('mhsw', ['rows' => $rows]);
    }


    public function detail($nim)
    {
        $row = (new \App\Models\MahasiswaModel())->find($nim);
        if (! $row) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("NIM $nim tidak ditemukan.");
        }
        return $this->render('mhsw_detail', ['row' => $row]);
    }

    
}
