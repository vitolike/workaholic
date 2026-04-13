<?php

class Chat extends Controller {

    public function __construct() {
        parent::__construct();
        if (!$this->session->has_userdata('user_id')) {
            redirect('/auth/login');
        }
    }

    public function index($conversationId = null) {
        $userId = $this->session->userdata('user_id');

        // Buscar lista de conversas ativas do usuário
        $conversations = $this->qb->table('conversations')
            ->select('conversations.*, users.first_name, users.last_name, users.avatar, 
                     (SELECT content FROM messages WHERE conversation_id = conversations.id ORDER BY created_at DESC LIMIT 1) as last_message')
            ->join('conversation_participants', 'conversation_participants.conversation_id', '=', 'conversations.id')
            ->join('conversation_participants as other', 'other.conversation_id', '=', 'conversations.id', 'inner')
            ->whereRaw('other.user_id != ' . $this->qb->pdo()->quote($userId))
            ->join('users', 'users.id', '=', 'other.user_id')
            ->where('conversation_participants.user_id', $userId)
            ->get()->resultArray();

        $activeChat = null;
        $messages = [];
        if ($conversationId) {
            $activeChat = $this->qb->table('conversations')->where('id', $conversationId)->get()->rowArray();
            $messages = $this->qb->table('messages')
                ->where('conversation_id', $conversationId)
                ->orderBy('created_at', 'ASC')
                ->get()->resultArray();
        }

        $this->view('layouts/header');
        $this->view('chat/index', [
            'conversations' => $conversations,
            'activeChat' => $activeChat,
            'messages' => $messages
        ]);
        $this->view('layouts/footer');
    }

    /**
     * Iniciar conversa com um usuário
     */
    public function start($targetUserId) {
        $myId = $this->session->userdata('user_id');
        
        // Verificar se já existe conversa direta entre os dois
        // (Simplificado: buscando conversa onde ambos participam)
        $existing = $this->qb->query("
            SELECT cp1.conversation_id 
            FROM conversation_participants cp1
            JOIN conversation_participants cp2 ON cp1.conversation_id = cp2.conversation_id
            JOIN conversations c ON c.id = cp1.conversation_id
            WHERE cp1.user_id = ? AND cp2.user_id = ? AND c.context_type = 'direct'
        ", [$myId, $targetUserId])->fetch(PDO::FETCH_ASSOC);

        if ($existing) {
            redirect('/chat/index/' . $existing['conversation_id']);
        }

        // Criar nova conversa
        $this->qb->table('conversations')->insert([
            'context_type' => 'direct',
            'created_by' => $myId
        ]);
        $convId = $this->qb->insertId();

        $this->qb->table('conversation_participants')->insert(['conversation_id' => $convId, 'user_id' => $myId]);
        $this->qb->table('conversation_participants')->insert(['conversation_id' => $convId, 'user_id' => $targetUserId]);

        redirect('/chat/index/' . $convId);
    }

    public function send() {
        if ($this->input->method() === 'POST') {
            $convId = $this->input->post('conversation_id');
            $content = $this->input->post('message', '', true);
            $userId = $this->session->userdata('user_id');

            // Validação de contatos externos (Moderation)
            $validation = $this->_validate_policy($content, $convId, $userId);
            if ($validation !== true) {
                return $this->response($validation, 403);
            }

            $this->qb->table('messages')->insert([
                'conversation_id' => $convId,
                'sender_user_id' => $userId,
                'content' => $content
            ]);

            // Trigger Notification for the recipient
            $otherParticipant = $this->qb->table('conversation_participants')
                ->where('conversation_id', $convId)
                ->where('user_id !=', $userId)
                ->get()->rowArray();

            if ($otherParticipant) {
                $sender = $this->qb->table('users')->where('id', $userId)->get()->rowArray();
                $this->qb->table('notifications')->insert([
                    'user_id' => $otherParticipant['user_id'],
                    'type' => 'message',
                    'title' => 'Nova mensagem de ' . $sender['first_name'],
                    'body' => (strlen($content) > 50) ? substr($content, 0, 47) . '...' : $content,
                    'link' => '/chat/index/' . $convId
                ]);
            }

            return $this->response(['success' => true], 200);
        }
    }

    private function _validate_policy($message, $convId, $userId) {
        $prohibitedPatterns = [
            '/[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}/i' => 'e-mail',
            '/(?:whatsapp|wpp|zap)/i' => 'whatsapp',
            '/(?:\+?55\s?)?(?:\(?\d{2}\)?\s?)?\d{4,5}[-\s]?\d{4}/' => 'telefone',
            '/instagram|insta/i' => 'instagram',
            '/t\.me|telegram/i' => 'telegram',
            '/http(s)?:\/\//i' => 'link externo'
        ];

        foreach ($prohibitedPatterns as $pattern => $type) {
            if (preg_match($pattern, $message)) {
                $this->qb->table('contact_violation_attempts')->insert([
                    'user_id' => $userId,
                    'conversation_id' => $convId,
                    'raw_content' => $message,
                    'detected_pattern' => $type,
                    'action_taken' => 'blocked'
                ]);

                return [
                    'success' => false,
                    'error' => 'Violação de política: contatos externos (' . $type . ') são proibidos no chat.'
                ];
            }
        }
        return true;
    }
}
