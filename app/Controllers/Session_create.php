<?php
namespace App\Controllers;

use App\Models\UserModel;

class Session_create extends BaseController
{
    public function store() // POST /login
    {
        $u = trim($this->request->getPost('username') ?? '');
        $p = (string) $this->request->getPost('password');

        $user = (new UserModel())->where('username', $u)->first();

        // DEBUG
        // dd([
        //     'posted_u'      => $u,
        //     'has_user'      => (bool)$user,
        //     'posted_p_len'  => strlen($p),
        //     'hash_prefix'   => $user ? substr($user['password_hash'], 0, 20) : null,
        //     'verify'        => $user ? password_verify($p, $user['password_hash']) : null,
        //   ]);
          

        if (!$user || !password_verify($p, $user['password_hash'])) {
            return redirect()->back()->withInput()->with('error', 'Username/password salah.');
        }

        session()->set([
            'user_id'   => $user['id'],
            'username'  => $user['username'],
            'logged_in' => true,
        ]);
        return redirect()->to(site_url('/'));
    }
}
