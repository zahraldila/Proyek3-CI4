<?php
namespace App\Models;

use CodeIgniter\Model;

class MahasiswaModel extends Model
{
    // DB: mahasiswa, Table: biodata
    protected $table            = 'biodata';
    protected $primaryKey       = 'nim';
    protected $useAutoIncrement = false;

    protected $allowedFields = [
        'nim',
        'nama_lengkap',
        'jenis_kelamin',
        'tanggal_lahir'
    ];

    public function allRows()
    {
        return $this->orderBy('nim','ASC')->findAll();
    }


}
