<?php

namespace App\Controllers;

use App\Models\UserModel;

class User extends BaseController
{
    public function profile(): string
    {
        $userModel = new UserModel();
        $user = $userModel->find(session()->get('userId'));

        $data = [
            'title' => 'Profil Saya - MoodGenre',
            'user'  => $user,
        ];

        return view('user/profile', $data);
    }

    public function updateProfile()
    {
        $userModel = new UserModel();
        $userId = session()->get('userId');

        $rules = [
            'name' => 'required|min_length[3]|max_length[100]',
            'email' => "required|valid_email|is_unique[users.email,id,{$userId}]",
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $updateData = [
            'name'  => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
        ];

        // If password is provided, update it too
        $password = $this->request->getPost('password');
        if (!empty($password)) {
            if (strlen($password) < 6) {
                return redirect()->back()->withInput()->with('errors', ['password' => 'Password minimal 6 karakter.']);
            }
            $updateData['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $userModel->update($userId, $updateData);

        // Update session data
        session()->set([
            'userName'  => $updateData['name'],
            'userEmail' => $updateData['email'],
        ]);

        return redirect()->to('/profile')->with('success', 'Profil berhasil diperbarui.');
    }
}
