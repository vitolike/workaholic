<div class="max-w-7xl mx-auto px-6 pt-12 pb-24">
    <!-- Welcome Header -->
    <div class="mb-12 flex flex-col md:flex-row md:items-end justify-between gap-8">
        <div>
            <div class="flex items-center gap-2 mb-4 text-primary-600 font-bold uppercase tracking-widest text-xs">
                <i class="fa-solid fa-house-chimney"></i>
                Visão Geral
            </div>
            <h1 class="text-4xl md:text-5xl font-black text-slate-900 tracking-tighter leading-none mb-4">
                Olá, <?= htmlspecialchars($user['first_name']) ?>! 👋
            </h1>
            <p class="text-slate-500 font-medium text-lg">Pronto para conquistar novos projetos hoje?</p>
        </div>
        <div class="flex flex-wrap gap-4">
            <a href="/services/create" class="flex items-center justify-center gap-2 px-6 py-4 bg-primary-600 text-white rounded-2xl font-bold shadow-2xl shadow-primary-500/30 hover:bg-primary-700 hover:-translate-y-1 transition-all active:translate-y-0">
                <i class="fa-solid fa-plus text-sm"></i>
                Vender Serviço
            </a>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-12">
        <div class="hero-card p-8 group">
            <div class="flex items-center justify-between mb-6">
                <div class="w-14 h-14 bg-primary-50 text-primary-600 rounded-2xl flex items-center justify-center text-2xl shadow-lg shadow-primary-500/5 group-hover:bg-primary-600 group-hover:text-white transition-all">
                    <i class="fa-solid fa-briefcase"></i>
                </div>
                <span class="px-3 py-1 bg-emerald-100 text-emerald-700 text-[10px] font-black uppercase tracking-widest rounded-full">Ativos</span>
            </div>
            <p class="text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Trabalhos em Andamento</p>
            <h3 class="text-4xl font-black text-slate-900 tracking-tighter"><?= $stats['active_services'] ?? 0 ?></h3>
        </div>

        <div class="hero-card p-8 group">
            <div class="flex items-center justify-between mb-6">
                <div class="w-14 h-14 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center text-2xl shadow-lg shadow-indigo-500/5 group-hover:bg-indigo-600 group-hover:text-white transition-all">
                    <i class="fa-solid fa-paper-plane"></i>
                </div>
                <span class="px-3 py-1 bg-slate-100 text-slate-500 text-[10px] font-black uppercase tracking-widest rounded-full">Enviadas</span>
            </div>
            <p class="text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Propostas</p>
            <h3 class="text-4xl font-black text-slate-900 tracking-tighter"><?= $stats['proposals_sent'] ?></h3>
        </div>

        <div class="hero-card p-8 group border-2 border-primary-100">
            <div class="flex items-center justify-between mb-6">
                <div class="w-14 h-14 bg-slate-900 text-white rounded-2xl flex items-center justify-center text-2xl shadow-lg shadow-slate-900/20 group-hover:bg-primary-600 transition-all">
                    <i class="fa-solid fa-comments"></i>
                </div>
                <?php if($stats['messages_unread'] > 0): ?>
                    <span class="px-3 py-1 bg-red-100 text-red-700 text-[10px] font-black uppercase tracking-widest rounded-full animate-pulse">Novas</span>
                <?php endif; ?>
            </div>
            <p class="text-xs font-black text-slate-400 uppercase tracking-widest mb-2">Mensagens</p>
            <h3 class="text-4xl font-black text-slate-900 tracking-tighter"><?= $stats['messages_unread'] ?> Não lidas</h3>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
        <!-- Recent Activity -->
        <div class="lg:col-span-8 space-y-8">
            <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-2xl shadow-slate-200/50 p-10">
                <div class="flex items-center justify-between mb-10">
                    <h2 class="text-2xl font-black text-slate-900 tracking-tighter italic flex items-center gap-3">
                        <i class="fa-solid fa-bolt-lightning text-primary-600"></i>
                        Atividades Recentes
                    </h2>
                    <a href="#" class="text-xs font-black text-primary-600 uppercase tracking-widest border-b-2 border-primary-50">Explorar tudo</a>
                </div>
                
                <div class="space-y-8">
                    <!-- Empty State Modern -->
                    <div class="text-center py-16 flex flex-col items-center">
                        <div class="w-32 h-32 bg-slate-50 rounded-[2rem] flex items-center justify-center text-slate-200 mb-8 rotate-3">
                            <i class="fa-solid fa-ghost text-6xl"></i>
                        </div>
                        <h3 class="text-xl font-black text-slate-900 mb-4">Ainda meio vazio por aqui...</h3>
                        <p class="text-slate-500 font-medium max-w-sm mb-10">Que tal começar a explorar novas oportunidades e fazer sua primeira proposta hoje?</p>
                        <div class="flex gap-4">
                            <a href="/services" class="px-6 py-3 bg-slate-900 text-white rounded-xl text-xs font-black uppercase tracking-widest hover:bg-primary-600 transition-all shadow-xl">Explorar Serviços</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar Actions -->
        <div class="lg:col-span-4 space-y-8">
            <!-- Profile Premium Card -->
            <div class="bg-gradient-to-br from-slate-900 via-slate-800 to-slate-900 rounded-[2.5rem] p-10 text-white shadow-2xl relative overflow-hidden group">
                <i class="fa-solid fa-crown absolute -top-4 -right-4 text-8xl text-white/5 rotate-12"></i>
                
                <div class="flex items-center gap-6 mb-10 relative z-10">
                    <div class="w-20 h-20 rounded-[1.5rem] bg-white/10 backdrop-blur-md p-1 border border-white/20 shrink-0 shadow-2xl">
                        <?php if(isset($user['avatar']) && $user['avatar']): ?>
                            <img src="<?= $user['avatar'] ?>" class="w-full h-full object-cover rounded-[1.25rem]">
                        <?php else: ?>
                            <div class="w-full h-full flex items-center justify-center text-3xl font-black text-white/40">
                                <?= strtoupper(substr($user['first_name'], 0, 1)) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div>
                        <h3 class="font-black text-xl tracking-tight leading-tight mb-1"><?= htmlspecialchars($user['first_name'] . ' ' . $user['last_name']) ?></h3>
                        <div class="inline-flex items-center gap-2 px-2 py-0.5 bg-primary-600 text-[10px] font-black uppercase tracking-widest rounded-md">
                            <i class="fa-solid fa-check-circle"></i> Verificado
                        </div>
                    </div>
                </div>
                
                <div class="space-y-4 relative z-10">
                    <a href="/me/edit" class="flex items-center justify-between w-full p-4 rounded-2xl bg-white text-slate-900 hover:bg-primary-50 transition-all text-xs font-black uppercase tracking-widest">
                        Ajustar Perfil
                        <i class="fa-solid fa-chevron-right"></i>
                    </a>
                    <a href="#" class="flex items-center justify-between w-full p-4 rounded-2xl bg-white/5 border border-white/10 hover:bg-white/10 transition-all text-xs font-black uppercase tracking-widest">
                        Configurações
                        <i class="fa-solid fa-gear"></i>
                    </a>
                </div>

                <div class="mt-10 pt-10 border-t border-white/5 relative z-10">
                    <p class="text-[10px] text-white/40 uppercase tracking-widest font-black mb-6">Seu Nível Atual</p>
                    <div class="flex items-center justify-between">
                        <div>
                            <span class="text-3xl font-black tracking-tighter italic">STARTER</span>
                            <p class="text-[10px] text-primary-400 font-bold mt-1">Grátis para sempre</p>
                        </div>
                        <button class="px-5 py-2.5 bg-primary-600 text-white rounded-xl text-[10px] font-black uppercase tracking-widest shadow-xl shadow-primary-500/30 hover:bg-primary-700 transition-all active:translate-y-1">UPGRADE</button>
                    </div>
                </div>
            </div>

            <!-- Modern Tip Card -->
            <div class="hero-card p-10 border-indigo-100 bg-indigo-50/10">
                 <div class="w-12 h-12 bg-indigo-100 text-indigo-600 rounded-2xl flex items-center justify-center text-xl mb-6">
                    <i class="fa-solid fa-lightbulb"></i>
                 </div>
                 <h4 class="text-lg font-black text-slate-900 mb-3 tracking-tight">Dica de Pro</h4>
                 <p class="text-slate-500 font-medium leading-relaxed italic text-sm">
                    "Perfis com portfólios detalhados e foto profissional têm 5x mais chances de serem contratados na primeira semana."
                 </p>
            </div>
        </div>
    </div>
</div>

