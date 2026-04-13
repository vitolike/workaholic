<?php

class Services extends Controller {
    
    public function index() {
        // Buscar categorias para o filtro lateral
        $categories = $this->qb->table('categories')->where('parent_id', null)->get()->resultArray();
        
        // Buscar serviços ativos
        $services = $this->qb->table('services')
            ->select('services.*, users.first_name, users.last_name, users.avatar, categories.name as category_name')
            ->join('users', 'users.id', '=', 'services.user_id')
            ->join('categories', 'categories.id', '=', 'services.category_id')
            ->where('services.is_active', true)
            ->where('services.moderation_status', 'approved')
            ->orderBy('services.created_at', 'DESC')
            ->get()->resultArray();

        $this->view('layouts/header');
        $this->view('services/index', [
            'categories' => $categories,
            'services' => $services
        ]);
        $this->view('layouts/footer');
    }

    public function create() {
        // Apenas profissionais podem criar serviços
        if (!$this->session->has_userdata('user_id')) {
            redirect('/auth/login');
        }

        $userId = $this->session->userdata('user_id');
        $user = $this->qb->table('users')->where('id', $userId)->get()->rowArray();

        if ($user['account_type'] !== 'professional') {
            $this->session->set_userdata('error', 'Você precisa ativar seu perfil profissional para publicar serviços.');
            redirect('/me/edit');
        }

        if ($this->input->method() === 'POST') {
            $title = $this->input->post('title', '', true);
            $categoryId = $this->input->post('category_id');
            $description = $this->input->post('description', '', true);
            $price = $this->input->post('price');
            $delivery = $this->input->post('delivery_time_days');

            if ($title && $categoryId && $description) {
                // Slug básico
                $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title))) . '-' . time();

                $this->qb->table('services')->insert([
                    'user_id' => $userId,
                    'category_id' => $categoryId,
                    'title' => $title,
                    'slug' => $slug,
                    'description' => $description,
                    'price' => $price,
                    'delivery_time_days' => $delivery,
                    'is_active' => true,
                    'moderation_status' => 'approved' // Auto-aprovação para o dev
                ]);

                $this->session->set_userdata('success', 'Serviço publicado com sucesso!');
                redirect('/services');
            }
        }

        $categories = $this->qb->table('categories')->get()->resultArray();

        $this->view('layouts/header');
        $this->view('services/create', ['categories' => $categories]);
        $this->view('layouts/footer');
    }

    public function details($slug = null) {
        if (!$slug) redirect('/services');

        $service = $this->qb->table('services')
            ->select('services.*, users.first_name, users.last_name, users.avatar, users.headline, categories.name as category_name')
            ->join('users', 'users.id', '=', 'services.user_id')
            ->join('categories', 'categories.id', '=', 'services.category_id')
            ->where('services.slug', $slug)
            ->get()->rowArray();

        if (!$service) redirect('/services');

        $this->view('layouts/header');
        $this->view('services/view', ['service' => $service]);
        $this->view('layouts/footer');
    }
}
