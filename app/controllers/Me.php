<?php

class Me extends Controller {

    public function __construct() {
        parent::__construct();
        // Proteção de rota global para este controller
        if (!$this->session->has_userdata('user_id')) {
            redirect('/auth/login');
        }
    }

    public function edit() {
        $userId = $this->session->userdata('user_id');
        $user = $this->qb->table('users')->where('id', $userId)->get()->rowArray();

        if ($this->input->method() === 'POST') {
            $data = [
                'first_name' => $this->input->post('first_name', $user['first_name'], true),
                'last_name'  => $this->input->post('last_name', $user['last_name'], true),
                'headline'   => $this->input->post('headline', $user['headline'], true),
                'bio'        => $this->input->post('bio', $user['bio'], true),
                'city'       => $this->input->post('city', $user['city'], true),
                'state'      => $this->input->post('state', $user['state'], true),
                'phone'      => $this->input->post('phone', $user['phone'], true),
                'updated_at' => date('Y-m-d H:i:s')
            ];

            $this->qb->table('users')->where('id', $userId)->update($data);
            
            // Atualizar first_name na sessão caso tenha mudado
            $this->session->set_userdata('first_name', $data['first_name']);
            
            $this->session->set_userdata('success', 'Perfil atualizado com sucesso!');
            redirect('/me/edit');
        }

        $this->view('layouts/header');
        $this->view('me/edit', ['user' => $user]);
        $this->view('layouts/footer');
    }

    /**
     * Tornar o usuário um profissional
     */
    public function upgrade_professional() {
        $userId = $this->session->userdata('user_id');
        
        // Verifica se já é profissional
        $exists = $this->qb->table('professional_profiles')->where('user_id', $userId)->get()->rowArray();
        
        if (!$exists) {
            $this->qb->table('professional_profiles')->insert([
                'user_id' => $userId,
                'main_category_id' => 1, // Default para Tecnologia por enquanto
                'created_at' => date('Y-m-d H:i:s')
            ]);
            
            $this->qb->table('users')->where('id', $userId)->update(['account_type' => 'professional']);
            $this->session->set_userdata('success', 'Parabéns! Você agora é um profissional no Workaholic.');
        }
        
        redirect('/me/edit');
    }
}
