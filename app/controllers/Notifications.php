<?php

class Notifications extends Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->has_userdata('user_id')) {
            return $this->response(['error' => 'Unauthorized'], 401);
        }
    }

    public function index() {
        $userId = $this->session->userdata('user_id');
        $notifications = $this->qb->table('notifications')
            ->where('user_id', $userId)
            ->where('is_read', false)
            ->orderBy('created_at', 'DESC')
            ->get()->resultArray();

        return $this->response($notifications, 200);
    }

    public function mark_read($id) {
        $userId = $this->session->userdata('user_id');
        $this->qb->table('notifications')
            ->where('id', $id)
            ->where('user_id', $userId)
            ->update(['is_read' => true]);

        return $this->response(['success' => true], 200);
    }

    public function count() {
        $userId = $this->session->userdata('user_id');
        $count = $this->qb->table('notifications')
            ->where('user_id', $userId)
            ->where('is_read', false)
            ->countAllResults();

        return $this->response(['unread_count' => $count], 200);
    }
}
