<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login(): string
    {
        // If already logged in, redirect
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/')->getBody() ?? '';
        }

        $data = [
            'title' => 'Login - MoodGenre',
        ];

        return view('auth/login', $data);
    }

    public function attemptLogin()
    {
        $userModel = new UserModel();

        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = $userModel->where('email', $email)->first();

        if ($user && password_verify($password, $user['password'])) {
            session()->set([
                'userId'     => $user['id'],
                'userName'   => $user['name'],
                'userEmail'  => $user['email'],
                'role'       => $user['role'],
                'isLoggedIn' => true,
            ]);

            if ($user['role'] === 'admin') {
                return redirect()->to('/admin');
            }

            return redirect()->to('/test');
        }

        return redirect()->back()->with('error', 'Email atau password salah.')->withInput();
    }

    public function register(): string
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/')->getBody() ?? '';
        }

        $data = [
            'title' => 'Register - MoodGenre',
        ];

        return view('auth/register', $data);
    }

    public function attemptRegister()
    {
        $userModel = new UserModel();

        $rules = [
            'name'     => 'required|min_length[3]|max_length[100]',
            'email'    => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[6]',
            'confirm_password' => 'required|matches[password]',
        ];

        $messages = [
            'email' => [
                'is_unique' => 'Email sudah terdaftar.',
            ],
            'confirm_password' => [
                'matches' => 'Konfirmasi password tidak sama.',
            ],
        ];

        if (!$this->validate($rules, $messages)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        // Blokir registrasi dengan domain @moodgenre.com
        $email = $this->request->getPost('email');
        if (str_ends_with(strtolower($email), '@moodgenre.com')) {
            return redirect()->back()->withInput()->with('error', 'Domain email tersebut tidak diperbolehkan untuk registrasi.');
        }

        $userModel->save([
            'name'     => $this->request->getPost('name'),
            'email'    => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'     => 'user',
        ]);

        return redirect()->to('/login')->with('success', 'Registrasi berhasil! Silakan login.');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Berhasil logout.');
    }
}
