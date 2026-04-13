<section class="max-w-screen-xl mx-auto p-4 pt-10 h-[calc(100vh-100px)]">
    <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-2xl shadow-slate-200/50 flex overflow-hidden h-full">
        
        <!-- Conversation List (Left) -->
        <div class="w-full md:w-80 border-r border-slate-50 flex flex-col group">
            <div class="p-6 border-b border-slate-50 bg-slate-50/50">
                <h2 class="text-xl font-bold text-slate-900 mb-4">Mensagens</h2>
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <input type="text" placeholder="Buscar conversas..." class="w-full bg-white border border-slate-200 text-sm rounded-xl pl-10 h-10 focus:ring-primary-500 focus:border-primary-500 outline-none transition-all">
                </div>
            </div>

            <div class="flex-1 overflow-y-auto divide-y divide-slate-50">
                <?php if (empty($conversations)): ?>
                    <div class="p-8 text-center">
                        <p class="text-xs text-slate-400 italic">Nenhuma conversa ativa.</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($conversations as $conv): ?>
                        <a href="/chat/index/<?= $conv['id'] ?>" class="flex items-center gap-4 p-5 hover:bg-primary-50/30 transition-all <?= ($activeChat && $activeChat['id'] == $conv['id']) ? 'bg-primary-50 border-r-4 border-r-primary-500' : '' ?>">
                            <div class="w-12 h-12 rounded-2xl bg-slate-100 border border-white shadow-sm shrink-0 overflow-hidden ring-1 ring-slate-100">
                                 <?php if ($conv['avatar']): ?>
                                    <img src="<?= $conv['avatar'] ?>" class="w-full h-full object-cover">
                                <?php else: ?>
                                    <div class="w-full h-full flex items-center justify-center font-bold text-slate-300 text-sm"><?= strtoupper(substr($conv['first_name'], 0, 1)) ?></div>
                                <?php endif; ?>
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex justify-between items-baseline mb-1">
                                    <h4 class="font-bold text-slate-900 text-sm truncate"><?= htmlspecialchars($conv['first_name'] . ' ' . $conv['last_name']) ?></h4>
                                    <span class="text-[9px] text-slate-400 uppercase font-bold"><?= date('H:i', strtotime($conv['updated_at'])) ?></span>
                                </div>
                                <p class="text-xs text-slate-500 truncate"><?= htmlspecialchars($conv['last_message'] ?? 'Inicie a conversa...') ?></p>
                            </div>
                        </a>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>

        <!-- Message Window (Right) -->
        <div class="hidden md:flex flex-1 flex-col bg-slate-50/30">
            <?php if ($activeChat): ?>
                <!-- Active Chat Header -->
                <div class="px-8 py-4 bg-white border-b border-slate-100 flex items-center justify-between">
                    <div class="flex items-center gap-4">
                         <h3 class="font-bold text-slate-900">Conversa Ativa</h3>
                    </div>
                </div>

                <!-- Messages -->
                <div id="message-container" class="flex-1 overflow-y-auto p-8 space-y-6">
                    <?php foreach ($messages as $msg): ?>
                        <?php $isMe = ($msg['sender_user_id'] == $this->session->userdata('user_id')); ?>
                        <div class="flex <?= $isMe ? 'justify-end' : 'justify-start' ?>">
                             <div class="max-w-[70%] <?= $isMe ? 'bg-primary-600 text-white rounded-l-2xl rounded-tr-2xl shadow-lg shadow-primary-500/20' : 'bg-white text-slate-700 rounded-r-2xl rounded-tl-2xl border border-slate-100 shadow-sm' ?> p-4 text-sm leading-relaxed">
                                
                                <?php if ($msg['message_type'] === 'proposal'): ?>
                                    <div class="<?= $isMe ? 'text-white' : 'text-slate-900' ?> font-black text-xs mb-2 uppercase tracking-widest border-b border-current/20 pb-2">Proposta Comercial Recebida</div>
                                <?php endif; ?>

                                <?= nl2br(htmlspecialchars($msg['content'])) ?>

                                <?php if ($msg['message_type'] === 'proposal' && !$isMe): ?>
                                    <div class="mt-4 flex gap-2">
                                         <!-- Simplificado: O id da proposta não está na mensagem em si neste exemplo rápido, mas a lógica de controller aceita por ID -->
                                         <p class="text-[10px] italic opacity-70">Acesse o menu de propostas para responder oficialmente.</p>
                                    </div>
                                <?php endif; ?>

                                <div class="text-[9px] mt-2 <?= $isMe ? 'text-primary-100' : 'text-slate-400' ?> font-bold text-right uppercase tracking-widest">
                                    <?= date('H:i', strtotime($msg['created_at'])) ?>
                                </div>
                             </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Input -->
                <div class="p-6 bg-white border-t border-slate-100">
                    <form id="chat-form" class="flex gap-4 items-center">
                        <input type="hidden" id="conv-id" value="<?= $activeChat['id'] ?>">
                        <!-- Botão de Proposta -->
                        <button type="button" data-modal-target="proposal-modal" data-modal-toggle="proposal-modal" class="p-2 text-primary-600 hover:bg-primary-50 rounded-xl transition-all" title="Enviar Proposta">
                             <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </button>
                        <button type="button" class="p-2 text-slate-400 hover:text-slate-600 transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"></path></svg>
                        </button>
                        <input type="text" id="chat-input" placeholder="Digite sua mensagem..." class="flex-1 bg-slate-50 border border-slate-100 rounded-2xl p-4 text-sm focus:ring-primary-500 focus:border-primary-500 outline-none transition-all">
                        <button type="submit" class="w-12 h-12 rounded-2xl bg-primary-600 text-white flex items-center justify-center hover:bg-primary-700 transition-all shadow-lg shadow-primary-500/30">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                        </button>
                    </form>
                    <div id="violation-warning" class="hidden mt-4 p-3 bg-red-50 text-red-600 text-xs font-bold rounded-xl border border-red-100"></div>
                </div>

            <?php else: ?>
                <div class="flex-1 flex flex-col items-center justify-center text-center p-12">
                    <div class="w-24 h-24 bg-slate-50 rounded-full flex items-center justify-center text-slate-200 mb-6">
                         <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-slate-900 mb-2">Selecione uma conversa</h3>
                    <p class="text-slate-500 max-w-xs mx-auto text-sm italic">Clique em um dos seus contatos ao lado para iniciar ou continuar uma negociação.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const chatForm = document.getElementById('chat-form');
    const chatInput = document.getElementById('chat-input');
    const convId = document.getElementById('conv-id');
    const warning = document.getElementById('violation-warning');
    const container = document.getElementById('message-container');

    if (container) container.scrollTop = container.scrollHeight;

    if (chatForm) {
        chatForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            const message = chatInput.value.trim();
            if (!message) return;

            warning.classList.add('hidden');

            try {
                const formData = new FormData();
                formData.append('conversation_id', convId.value);
                formData.append('message', message);

                const response = await fetch('/chat/send', {
                    method: 'POST',
                    body: formData
                });

                const result = await response.json();

                if (response.ok) {
                    location.reload(); // Simplificado para persistência no monólito
                } else {
                    warning.textContent = result.error;
                    warning.classList.remove('hidden');
                }
            } catch (err) {
                console.error('Chat error:', err);
            }
        });
    }
});
</script>

<!-- Send Proposal Modal -->
<div id="proposal-modal" tabindex="-1" aria-hidden="true" class="fixed top-0 left-0 right-0 z-50 hidden w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative w-full max-w-md max-h-full">
        <!-- Modal content -->
        <div class="relative bg-white rounded-[2.5rem] shadow-2xl overflow-hidden border border-slate-100">
            <!-- Modal header -->
            <div class="flex items-center justify-between p-6 border-b border-slate-50 bg-slate-50/50">
                <h3 class="text-xl font-bold text-slate-900">Nova Proposta</h3>
                <button type="button" class="text-slate-400 bg-transparent hover:bg-slate-100 hover:text-slate-900 rounded-lg text-sm w-8 h-8 flex justify-center items-center" data-modal-hide="proposal-modal">
                    <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6"/>
                    </svg>
                </button>
            </div>
            <!-- Modal body -->
            <form action="/proposals/create" method="POST" class="p-8 space-y-6">
                <input type="hidden" name="conversation_id" value="<?= $activeChat['id'] ?>">
                <!-- Buscando o receiver_id (participante que não é o atual) -->
                <?php 
                    $myId = $this->session->userdata('user_id');
                    $otherParticipant = $this->qb->table('conversation_participants')->where('conversation_id', $activeChat['id'])->where('user_id !=', $myId)->get()->rowArray();
                ?>
                <input type="hidden" name="receiver_id" value="<?= $otherParticipant['user_id'] ?>">
                
                <div>
                    <label class="block mb-2 text-xs font-bold text-slate-400 uppercase tracking-widest">Valor Total (R$)</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400 font-bold">R$</span>
                        <input type="number" name="amount" step="0.01" placeholder="0,00" class="bg-slate-50 border border-slate-200 text-slate-900 text-lg font-black rounded-2xl focus:ring-primary-500 focus:border-primary-500 block w-full pl-12 p-4 outline-none transition-all" required>
                    </div>
                </div>

                <div>
                    <label class="block mb-2 text-xs font-bold text-slate-400 uppercase tracking-widest">Condições / Descrição</label>
                    <textarea name="description" rows="4" class="bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-2xl focus:ring-primary-500 focus:border-primary-500 block w-full p-4 outline-none transition-all" placeholder="O que está incluso neste valor? Qual o prazo estimado?"></textarea>
                </div>

                <div class="pt-4 flex flex-col gap-3">
                    <button type="submit" class="w-full py-4 bg-primary-600 text-white rounded-2xl font-bold hover:bg-primary-700 transition-all shadow-xl shadow-primary-500/30 text-lg transform hover:-translate-y-1 active:translate-y-0">Enviar Proposta Oficial</button>
                    <p class="text-[10px] text-center text-slate-400 uppercase tracking-widest font-bold">Este valor será bloqueado em caução/escrow</p>
                </div>
            </form>
        </div>
    </div>
</div>
