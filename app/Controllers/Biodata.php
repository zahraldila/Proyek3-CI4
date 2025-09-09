<?php
namespace App\Controllers;

use App\Models\MahasiswaModel;

class Biodata extends BaseController
{
    public function index()
    {
        $m = new MahasiswaModel();
        $data['rows']    = $m->orderBy('nama_lengkap','asc')->findAll();
        $data['content'] = view('mhsw', $data); 
        return view('template', $data);
    }

    public function create()
    {
        $data['content'] = view('biodata'); // form tambah mahasiswa
        return view('template', $data);
    }

    public function store()
    {
        $rules = [
            'nim' => [
                'rules'  => 'required|numeric|exact_length[9]|is_unique[biodata.nim]',
                'errors' => [
                    'required'     => 'NIM wajib diisi.',
                    'numeric'      => 'NIM hanya boleh angka.',
                    'exact_length' => 'NIM harus terdiri dari 9 digit.',
                    'is_unique'    => 'NIM sudah ada di database.',
                ]
            ],
            'nama_lengkap' => [
                'rules'  => 'required|string',
                'errors' => [
                    'required' => 'Nama lengkap wajib diisi.'
                ]
            ],
            'jenis_kelamin' => [
                'rules'  => 'required|in_list[L,P]',
                'errors' => [
                    'required' => 'Jenis kelamin wajib dipilih.',
                    'in_list'  => 'Jenis kelamin tidak valid.'
                ]
            ],
            'tanggal_lahir' => [
                'rules'  => 'required|valid_date[Y-m-d]',
                'errors' => [
                    'required'   => 'Tanggal lahir wajib diisi.',
                    'valid_date' => 'Format tanggal lahir tidak valid (YYYY-MM-DD).'
                ]
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()
                   ->with('errors', $this->validator->getErrors())
                   ->with('error', 'Periksa kembali input kamu.');
        }

        $m = new MahasiswaModel();
        $m->insert([
            'nim'            => $this->request->getPost('nim'),
            'nama_lengkap'   => $this->request->getPost('nama_lengkap'),
            'jenis_kelamin'  => $this->request->getPost('jenis_kelamin'),
            'tanggal_lahir'  => $this->request->getPost('tanggal_lahir'),
        ]);

        return redirect()->to(site_url('biodata'))
                         ->with('success', 'Data berhasil disimpan.');
    }
}
