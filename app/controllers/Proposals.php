<?php

class Proposals extends Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->has_userdata('user_id')) {
            redirect('/auth/login');
        }
    }

    public function create() {
        if ($this->input->method() === 'POST') {
            $convId = $this->input->post('conversation_id');
            $receiverId = $this->input->post('receiver_id');
            $amount = $this->input->post('amount');
            $description = $this->input->post('description', '', true);
            $userId = $this->session->userdata('user_id');

            if ($convId && $amount) {
                $this->qb->table('proposals')->insert([
                    'conversation_id' => $convId,
                    'sender_user_id' => $userId,
                    'receiver_user_id' => $receiverId,
                    'amount' => $amount,
                    'description' => $description,
                    'status' => 'pending',
                    'created_at' => date('Y-m-d H:i:s')
                ]);

                // Enviar uma mensagem automática no chat informando da proposta
                $this->qb->table('messages')->insert([
                    'conversation_id' => $convId,
                    'sender_user_id' => $userId,
                    'content' => "💰 ENVIEI UMA PROPOSTA: R$ " . number_format($amount, 2, ',', '.') . "\n" . $description,
                    'message_type' => 'proposal'
                ]);

                // Notificar o recebedor
                $this->qb->table('notifications')->insert([
                    'user_id' => $receiverId,
                    'type' => 'proposal',
                    'title' => 'Nova proposta comercial',
                    'body' => 'Você recebeu uma proposta de R$ ' . number_format($amount, 2, ',', '.'),
                    'link' => '/chat/index/' . $convId
                ]);

                $this->session->set_userdata('success', 'Proposta enviada!');
                redirect('/chat/index/' . $convId);
            }
        }
    }

    public function accept($id) {
        $userId = $this->session->userdata('user_id');
        $proposal = $this->qb->table('proposals')->where('id', $id)->get()->rowArray();

        if ($proposal && $proposal['receiver_user_id'] == $userId) {
            $this->qb->table('proposals')->where('id', $id)->update(['status' => 'accepted']);
            
            // Mensagem de confirmação no chat
            $this->qb->table('messages')->insert([
                'conversation_id' => $proposal['conversation_id'],
                'sender_user_id' => $userId,
                'content' => '✅ ACEITEI A PROPOSTA! Vamos começar os trabalhos.',
                'message_type' => 'system'
            ]);

            // Notificar o remetente
            $this->qb->table('notifications')->insert([
                'user_id' => $proposal['sender_user_id'],
                'type' => 'proposal_accepted',
                'title' => 'Proposta Aceita!',
                'body' => 'Sua proposta de R$ ' . number_format($proposal['amount'], 2, ',', '.') . ' foi aceita.',
                'link' => '/chat/index/' . $proposal['conversation_id']
            ]);
        }
        
        redirect('/chat/index/' . $proposal['conversation_id']);
    }

    public function reject($id) {
        $userId = $this->session->userdata('user_id');
        $proposal = $this->qb->table('proposals')->where('id', $id)->get()->rowArray();

        if ($proposal && $proposal['receiver_user_id'] == $userId) {
            $this->qb->table('proposals')->where('id', $id)->update(['status' => 'rejected']);
            
            $this->qb->table('messages')->insert([
                'conversation_id' => $proposal['conversation_id'],
                'sender_user_id' => $userId,
                'content' => '❌ RECUSEI A PROPOSTA.',
                'message_type' => 'system'
            ]);
        }
        
        redirect('/chat/index/' . $proposal['conversation_id']);
    }
}
