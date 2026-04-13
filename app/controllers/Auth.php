<?php

class Auth extends Controller {

    public function login() {
        if ($this->input->method() === 'POST') {
            $email = $this->input->post('email', '', true);
            $password = $this->input->post('password');

            $user = $this->qb->table('users')->where('email', $email)->get()->rowArray();

            if ($user && password_verify($password, $user['password_hash'])) {
                $this->session->set_userdata('user_id', $user['id']);
                $this->session->set_userdata('role_id', $user['role_id']);
                $this->session->set_userdata('first_name', $user['first_name']);
                redirect('/dashboard');
            } else {
                $this->session->set_userdata('error', 'Credenciais inválidas.');
            }
        }

        $this->view('layouts/header');
        $this->view('auth/login');
        $this->view('layouts/footer');
    }
    
    public function logout() {
        $this->session->sess_destroy();
        redirect('/');
    }

    public function register() {
        if ($this->input->method() === 'POST') {
            $firstName = $this->input->post('first_name', '', true);
            $lastName = $this->input->post('last_name', '', true);
            $email = $this->input->post('email', '', true);
            $password = $this->input->post('password');

            // Quick validation for demonstration
            if ($firstName && $lastName && $email && $password) {
                // Determine a basic username from email
                $username = explode('@', $email)[0] . random_int(100, 999);
                
                $this->qb->table('users')->insert([
                    'first_name' => $firstName,
                    'last_name' => $lastName,
                    'username' => $username,
                    'email' => $email,
                    'password_hash' => password_hash($password, PASSWORD_DEFAULT),
                    'role_id' => 3, // default role
                    'account_type' => 'client' // default type
                ]);

                $this->session->set_userdata('success', 'Conta criada com sucesso! Faça login.');
                redirect('/auth/login');
            } else {
                $this->session->set_userdata('error', 'Preencha todos os campos!');
            }
        }

        $this->view('layouts/header');
        $this->view('auth/register');
        $this->view('layouts/footer');
    }
}
