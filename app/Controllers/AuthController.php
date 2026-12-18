<?php

namespace App\Controllers;

use App\Models\UserModel;

class AuthController extends BaseController
{
    public function login()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/' . session()->get('user_role') . '/dashboard');
        }

        return view('auth/login');
    }

    public function attemptLogin()
    {
        $identity = trim((string) $this->request->getPost('identity'));
        $password = (string) $this->request->getPost('password');

        if ($identity === '' || $password === '') {
            return redirect()->back()->withInput()->with('error', 'Email/username dan kata sandi wajib diisi.');
        }

        $userModel = new UserModel();
        $user = $userModel->groupStart()
            ->where('email', $identity)
            ->orWhere('username', $identity)
            ->groupEnd()
            ->first();

        if (! $user || ! password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Email/username atau kata sandi salah.');
        }

        if ($user['status'] !== 'active') {
            return redirect()->back()->withInput()->with('error', 'Akun Anda sedang dinonaktifkan atau ditangguhkan.');
        }

        $this->setUserSession($user);

        return redirect()->to('/' . $user['role'] . '/dashboard')->with('success', 'Selamat datang kembali, ' . $user['nama_lengkap'] . '!');
    }

    public function quickLogin(string $role)
    {
        $allowedRoles = ['petani', 'supplier', 'buyer', 'admin'];
        if (! in_array($role, $allowedRoles, true)) {
            return redirect()->to('/login')->with('error', 'Peran demo tidak valid.');
        }

        $userModel = new UserModel();
        $user = $userModel->where('role', $role)->where('status', 'active')->first();

        if (! $user) {
            return redirect()->to('/login')->with('error', 'Akun demo untuk peran tersebut tidak ditemukan.');
        }

        $this->setUserSession($user);

        return redirect()->to('/' . $user['role'] . '/dashboard')->with('success', 'Masuk sebagai ' . $user['nama_lengkap'] . '.');
    }

    public function register()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/' . session()->get('user_role') . '/dashboard');
        }

        return view('auth/register');
    }

    public function attemptRegister()
    {
        $rules = [
            'nama_lengkap' => 'required|min_length[3]|max_length[100]',
            'username'     => 'required|alpha_numeric_punct|min_length[3]|max_length[50]|is_unique[users.username]',
            'email'        => 'required|valid_email|max_length[100]|is_unique[users.email]',
            'password'     => 'required|min_length[6]',
            'role'         => 'required|in_list[petani,supplier,buyer]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userModel = new UserModel();
        $role = (string) $this->request->getPost('role');

        $userId = $userModel->insert([
            'nama_lengkap' => trim((string) $this->request->getPost('nama_lengkap')),
            'username'     => trim((string) $this->request->getPost('username')),
            'email'        => trim((string) $this->request->getPost('email')),
            'password'     => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'         => $role,
            'telepon'      => trim((string) $this->request->getPost('telepon')),
            'alamat'       => trim((string) $this->request->getPost('alamat')),
            'status'       => 'active',
        ]);

        $user = $userModel->find($userId);
        $this->setUserSession($user);

        return redirect()->to('/' . $role . '/dashboard')->with('success', 'Registrasi berhasil! Selamat datang di AgriLink.');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login')->with('success', 'Anda telah keluar dari sistem.');
    }

    public function profile()
    {
        $userModel = new UserModel();
        $user = $userModel->find(session()->get('user_id'));

        return view('auth/profile', [
            'title' => 'Profil Saya',
            'user'  => $user,
        ]);
    }

    public function updateProfile()
    {
        $rules = [
            'nama_lengkap' => 'required|min_length[3]|max_length[100]',
            'telepon'      => 'permit_empty|max_length[20]',
            'alamat'       => 'permit_empty|max_length[500]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $userId = session()->get('user_id');
        $userModel = new UserModel();

        $data = [
            'nama_lengkap' => trim((string) $this->request->getPost('nama_lengkap')),
            'telepon'      => trim((string) $this->request->getPost('telepon')),
            'alamat'       => trim((string) $this->request->getPost('alamat')),
        ];

        $newPassword = (string) $this->request->getPost('new_password');
        if ($newPassword !== '') {
            if (strlen($newPassword) < 6) {
                return redirect()->back()->withInput()->with('error', 'Kata sandi baru minimal 6 karakter.');
            }
            $data['password'] = password_hash($newPassword, PASSWORD_DEFAULT);
        }

        $userModel->update($userId, $data);
        session()->set('user_name', $data['nama_lengkap']);

        return redirect()->to('/profile')->with('success', 'Profil berhasil diperbarui.');
    }

    public function uploadKtp()
    {
        $role = session()->get('user_role');
        if (! in_array($role, ['petani', 'supplier'], true)) {
            return redirect()->to('/profile')->with('error', 'Verifikasi KTP hanya untuk peran Petani dan Supplier.');
        }

        $rules = [
            'ktp_image' => [
                'rules'  => 'uploaded[ktp_image]|is_image[ktp_image]|mime_in[ktp_image,image/jpg,image/jpeg,image/png,image/webp]|max_size[ktp_image,2048]',
                'errors' => [
                    'uploaded' => 'File foto KTP wajib dipilih.',
                    'is_image' => 'File harus berupa gambar.',
                    'mime_in'  => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
                    'max_size' => 'Ukuran file maksimal 2MB.',
                ],
            ],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }

        $file = $this->request->getFile('ktp_image');
        $uploadDir = FCPATH . 'uploads/ktp';
        if (! is_dir($uploadDir)) {
            mkdir($uploadDir, 0775, true);
        }

        $newName = 'ktp_' . session()->get('user_id') . '_' . time() . '.' . $file->getExtension();
        $file->move($uploadDir, $newName);

        (new UserModel())->update((int) session()->get('user_id'), [
            'ktp_image'           => 'uploads/ktp/' . $newName,
            'verification_status' => 'pending',
            'verification_notes'  => null,
        ]);

        return redirect()->to('/profile')->with('success', 'Foto KTP berhasil diunggah dan sedang menunggu verifikasi Admin.');
    }

    private function setUserSession(array $user): void
    {
        $initials = '';
        $parts = preg_split('/\s+/', trim($user['nama_lengkap']));
        foreach (array_slice($parts, 0, 2) as $part) {
            $initials .= strtoupper(substr($part, 0, 1));
        }

        session()->set([
            'isLoggedIn'    => true,
            'user_id'       => (int) $user['id'],
            'user_name'     => $user['nama_lengkap'],
            'user_username' => $user['username'],
            'user_email'    => $user['email'],
            'user_role'     => $user['role'],
            'user_initials' => $initials ?: 'AG',
        ]);
    }
}
