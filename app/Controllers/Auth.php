<?php

namespace App\Controllers;

use App\Models\User;

class Auth extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new User();
    }

    public function login()
    {
        return view('auth/login');
    }

    public function register()
    {
        return view('auth/register');
    }

    public function doLogin()
    {
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $user = $this->userModel->verifyPassword($email, $password);

        if ($user) {
            session()->set([
                'user_id' => $user['id'],
                'user_name' => $user['name'],
                'user_email' => $user['email']
            ]);
            return redirect()->to('/dashboard');
        }

        return redirect()->to('/');
    }

    public function doRegister()
    {
        $name = $this->request->getPost('name');
        $email = $this->request->getPost('email');
        $password = $this->request->getPost('password');
        $passwordConfirm = $this->request->getPost('password_confirm');

        // Validation
        if ($password !== $passwordConfirm) {
            return redirect()->back()->with('error', 'Passwords do not match');
        }

        $existingUser = $this->userModel->getByEmail($email);
        if ($existingUser) {
            return redirect()->back()->with('error', 'Email already registered');
        }

        $this->userModel->register([
            'name' => $name,
            'email' => $email,
            'password' => $password,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ]);

        return redirect()->to('/login')->with('success', 'Registration successful, please login');
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/')->with('success', 'You have been logged out successfully');
    }
}
