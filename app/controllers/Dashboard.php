<?php

class Dashboard extends Controller {

    public function index() {
        // Proteção de rota: Só logados entram no dashboard
        if (!$this->session->has_userdata('user_id')) {
            redirect('/auth/login');
        }

        $userId = $this->session->userdata('user_id');
        
        // Buscar dados básicos do usuário
        $user = $this->qb->table('users')->where('id', $userId)->get()->rowArray();
        
        // Buscar resumo de atividades (Placeholder para futuras consultas reais)
        $data = [
            'user' => $user,
            'stats' => [
                'active_jobs' => 0,
                'proposals_sent' => 0,
                'messages_unread' => 0
            ]
        ];

        $this->view('layouts/header');
        $this->view('dashboard/index', $data);
        $this->view('layouts/footer');
    }
}
