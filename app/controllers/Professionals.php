<?php

class Professionals extends Controller {
    
    public function index() {
        // Categorias para filtro
        $categories = $this->qb->table('categories')->where('parent_id', null)->get()->resultArray();

        // Buscar profissionais
        $professionals = $this->qb->table('users')
            ->select('users.*, professional_profiles.profession_title, professional_profiles.experience_level, professional_profiles.rating_average, professional_profiles.total_jobs_done, categories.name as category_name')
            ->join('professional_profiles', 'professional_profiles.user_id', '=', 'users.id')
            ->join('categories', 'categories.id', '=', 'professional_profiles.main_category_id', 'left')
            ->where('users.account_type', 'professional')
            ->where('users.is_active', true)
            ->orderBy('professional_profiles.rating_average', 'DESC')
            ->get()->resultArray();

        $this->view('layouts/header');
        $this->view('professionals/index', [
            'categories' => $categories,
            'professionals' => $professionals
        ]);
        $this->view('layouts/footer');
    }

    public function details($username = null) {
        if (!$username) redirect('/professionals');

        $profile = $this->qb->table('users')
            ->select('users.*, professional_profiles.*, categories.name as category_name')
            ->join('professional_profiles', 'professional_profiles.user_id', '=', 'users.id')
            ->join('categories', 'categories.id', '=', 'professional_profiles.main_category_id', 'left')
            ->where('users.username', $username)
            ->get()->rowArray();

        if (!$profile) redirect('/professionals');

        // Buscar serviços deste profissional
        $services = $this->qb->table('services')->where('user_id', $profile['user_id'])->get()->resultArray();

        $this->view('layouts/header');
        $this->view('professionals/view', [
            'p' => $profile,
            'services' => $services
        ]);
        $this->view('layouts/footer');
    }
}
