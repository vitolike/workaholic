<?php
#[\AllowDynamicProperties]

class Home extends Controller {
    
    public function index(): void {
        // Se já está logado, vai direto para o feed social
        if ($this->session->has_userdata('user_id')) {
            redirect('/feed');
        }

        date_default_timezone_set('America/Sao_Paulo');
        $dbOk = $this->db !== null;

        // Render the landing page with Tailwind/Flowbite
        $this->view('layouts/header');
        $this->view('landing', ['dbOk' => $dbOk]);
        $this->view('layouts/footer');
    }
}