<?php

class Feed extends Controller {
    
    public function __construct() {
        parent::__construct();
        if (!$this->session->has_userdata('user_id')) {
            redirect('/auth/login');
        }
    }

    public function index() {
        $userId = $this->session->userdata('user_id');
        
        // Buscar posts (próprios e de quem segue - por enquanto todos para popular o feed)
        $posts = $this->qb->table('posts')
            ->select('posts.*, users.first_name, users.last_name, users.username, users.avatar, users.headline, 
                     (SELECT COUNT(*) FROM post_likes WHERE post_id = posts.id) as likes_count,
                     (SELECT COUNT(*) FROM post_comments WHERE post_id = posts.id) as comments_count')
            ->join('users', 'users.id', '=', 'posts.user_id')
            ->where('posts.deleted_at', null)
            ->orderBy('posts.created_at', 'DESC')
            ->get()->resultArray();

        // Profissionais recomendados (quem não segue)
        $recommended = $this->qb->table('users')
            ->select('users.*, professional_profiles.profession_title')
            ->join('professional_profiles', 'professional_profiles.user_id', '=', 'users.id')
            ->where('users.account_type', 'professional')
            ->limit(5)
            ->get()->resultArray();

        $this->view('layouts/header');
        $this->view('feed/index', [
            'posts' => $posts,
            'recommended' => $recommended
        ]);
        $this->view('layouts/footer');
    }

    public function create() {
        if ($this->input->method() === 'POST') {
            $content = $this->input->post('content', '', true);
            $userId = $this->session->userdata('user_id');

            if (trim($content)) {
                $this->qb->table('posts')->insert([
                    'user_id' => $userId,
                    'content' => $content,
                    'post_type' => 'text',
                    'visibility' => 'public'
                ]);
            }
        }
        redirect('/feed');
    }
}
