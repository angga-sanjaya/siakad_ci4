<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session()->get('logged_in')) {
            return redirect()->to('/mahasiswa');
        }

        helper(['form', 'url', 'security']);

        return view('auth/login');
    }

    public function prosesLogin()
    {
        helper(['form', 'url', 'security']);

        $session = session();
        $model = new UserModel();

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $user = $model->where('username', $username)->first();

        if ($user && password_verify($password, $user['password'])) {

            $session->regenerate();

            $session->set([
                'user_id'  => $user['id'],
                'nama'     => $user['nama'],
                'username' => $user['username'],
                'logged_in' => true
            ]);

            return redirect()->to('/mahasiswa');
        } else {

            return redirect()->back()
                ->withInput()
                ->with('error', 'Username atau password salah.');
        }
    }

    public function logout()
    {
        $session = session();
        $session->remove(['user_id', 'nama', 'username', 'logged_in']);
        $session->regenerate(true);

        return redirect()->to('/login')
            ->with('success', 'Anda berhasil logout.');
    }
}
