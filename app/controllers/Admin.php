<?php

class Admin extends Controller {

    public function __construct() {
        parent::__construct();
        // Verificar se é Admin ou Super Admin
        $roleId = $this->session->userdata('role_id');
        if (!in_array($roleId, [1, 2])) {
            redirect('/');
        }
    }

    public function index() {
        // Estatísticas rápidas
        $stats = [
            'total_users' => $this->qb->table('users')->countAllResults(),
            'active_services' => $this->qb->table('services')->where('is_active', true)->countAllResults(),
            'violations' => $this->qb->table('contact_violation_attempts')->countAllResults()
        ];

        // Últimas violações
        $violations = $this->qb->table('contact_violation_attempts')
            ->select('contact_violation_attempts.*, users.username, users.first_name')
            ->join('users', 'users.id', '=', 'contact_violation_attempts.user_id')
            ->orderBy('created_at', 'DESC')
            ->limit(10)
            ->get()->resultArray();

        $this->view('layouts/header');
        $this->view('admin/index', [
            'stats' => $stats,
            'violations' => $violations
        ]);
        $this->view('layouts/footer');
    }

    public function violations() {
        $violations = $this->qb->table('contact_violation_attempts')
            ->select('contact_violation_attempts.*, users.username, users.first_name, users.email')
            ->join('users', 'users.id', '=', 'contact_violation_attempts.user_id')
            ->orderBy('created_at', 'DESC')
            ->get()->resultArray();

        $this->view('layouts/header');
        $this->view('admin/violations', ['violations' => $violations]);
        $this->view('layouts/footer');
    }

    public function users() {
        $users = $this->qb->table('users')
            ->select('users.*, roles.name as role_name')
            ->join('roles', 'roles.id', '=', 'users.role_id')
            ->get()->resultArray();

        $this->view('layouts/header');
        $this->view('admin/users', ['users' => $users]);
        $this->view('layouts/footer');
    }

    public function toggle_status($userId) {
        $user = $this->qb->table('users')->where('id', $userId)->get()->rowArray();
        if ($user) {
            $newStatus = !$user['is_active'];
            $this->qb->table('users')->where('id', $userId)->update(['is_active' => $newStatus]);
        }
        redirect('/admin/users');
    }

    public function delete_service($id) {
        $this->qb->table('services')->where('id', $id)->delete();
        redirect('/admin/services');
    }

    public function services() {
        $services = $this->qb->table('services')
            ->select('services.*, users.first_name, users.last_name')
            ->join('users', 'users.id', '=', 'services.user_id')
            ->get()->resultArray();

        $this->view('layouts/header');
        $this->view('admin/services', ['services' => $services]);
        $this->view('layouts/footer');
    }
}
