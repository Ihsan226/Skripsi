<?php

namespace App\Controllers;
use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        return view('auth/login');
    }

    public function proses_login()
    {
        $session = session();
        $model = new UserModel();
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        $data = $model->where('username', $username)->first();

        if ($data) {
            $pass = $data['password'];
            $verify_pass = password_verify($password, $pass);
            if ($verify_pass) {
                $ses_data = [
                    'id_user'       => $data['id_user'],
                    'username'      => $data['username'],
                    'nama_depan'    => $data['nama_depan'],
                    'logged_in'     => TRUE
                ];
                $session->set($ses_data);
                return redirect()->to('/dashboard');
            } else {
                $session->setFlashdata('msg', 'Password Salah');
                return redirect()->to('/auth/login');
            }
        } else {
            $session->setFlashdata('msg', 'Username tidak ditemukan');
            return redirect()->to('/auth/login');
        }
    }

    public function register()
    {
        // Menampilkan halaman registrasi yang terpisah dari login
        return view('auth/register');
    }

    public function proses_register()
    {
        $model = new UserModel();

        // Validasi: cegah duplikat username dan email
        $rules = [
            'nama_depan'    => 'required|min_length[2]',
            'nama_belakang' => 'required|min_length[2]',
            'username'      => 'required|min_length[3]|is_unique[users.username]',
            'email'         => 'required|valid_email|is_unique[users.email]',
            'password'      => 'required|min_length[6]',
        ];

        $messages = [
            'username' => [
                'is_unique' => 'Username "{value}" sudah digunakan, silakan pilih username lain.',
            ],
            'email' => [
                'is_unique' => 'Email "{value}" sudah terdaftar, silakan gunakan email lain atau login.',
            ],
        ];

        if (! $this->validate($rules, $messages)) {
            session()->setFlashdata('errors', $this->validator->getErrors());
            session()->setFlashdata('old_input', $this->request->getPost());
            return redirect()->back();
        }

        $data = [
            'nama_depan'    => $this->request->getPost('nama_depan'),
            'nama_belakang' => $this->request->getPost('nama_belakang'),
            'username'      => $this->request->getPost('username'),
            'email'         => $this->request->getPost('email'),
            'password'      => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
        ];

        $model->save($data);
        session()->setFlashdata('msg', 'Registrasi Berhasil! Silakan Login.');
        return redirect()->to('/auth/login');
    }

    public function logout()
    {
        $session = session();
        $session->destroy();
        return redirect()->to('/auth/login');
    }
}