<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Profiles extends BaseController
{
    protected UserModel $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        if (! session()->get('logged_in')) {
            return redirect()->to('/auth/login');
        }

        $userId = session()->get('id_user');
        $user = $userId ? $this->userModel->find($userId) : null;

        if (! $user) {
            throw new PageNotFoundException('Profil pengguna tidak ditemukan.');
        }

        return view('profiles/index', [
            'title' => 'Profil Pengguna - Dimsum Yummyy',
            'user' => $user,
        ]);
    }

    public function update()
    {
        if (! session()->get('logged_in')) {
            return redirect()->to('/auth/login');
        }

        $userId = session()->get('id_user');
        $user = $userId ? $this->userModel->find($userId) : null;

        if (! $user) {
            throw new PageNotFoundException('Profil pengguna tidak ditemukan.');
        }

        $rules = [
            'nama_depan' => 'required|min_length[2]',
            'nama_belakang' => 'required|min_length[2]',
            'username' => 'required|min_length[3]|is_unique[users.username,id_user,' . $userId . ']',
            'email' => 'required|valid_email|is_unique[users.email,id_user,' . $userId . ']',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $candidateData = [
            'nama_depan' => $this->request->getPost('nama_depan'),
            'nama_belakang' => $this->request->getPost('nama_belakang'),
            'username' => $this->request->getPost('username'),
            'email' => $this->request->getPost('email'),
        ];

        $existingFields = array_flip(db_connect()->getFieldNames('users'));
        $data = array_intersect_key($candidateData, $existingFields);

        $this->userModel->update($userId, $data);

        session()->set([
            'nama_depan' => $data['nama_depan'],
            'username' => $data['username'],
            'email' => $data['email'],
        ]);

        session()->setFlashdata('success', 'Profil berhasil diperbarui.');
        return redirect()->to('/profiles');
    }
}
