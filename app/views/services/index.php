<section class="max-w-7xl mx-auto px-6 pt-16 pb-24">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-end mb-12 gap-6">
        <div>
            <div class="flex items-center gap-2 mb-4 text-primary-600 font-bold uppercase tracking-widest text-xs">
                <i class="fa-solid fa-store"></i>
                Marketplace
            </div>
            <h1 class="text-5xl font-black text-slate-900 tracking-tighter leading-none mb-4">Escolha sua Solução</h1>
            <p class="text-slate-500 font-medium text-lg">Encontre os melhores serviços prestados pelos talentos da nossa rede.</p>
        </div>
        <?php if ($this->session->has_userdata('user_id')): ?>
            <a href="/services/create" class="flex items-center justify-center gap-3 px-8 py-4 bg-primary-600 text-white rounded-[2rem] font-bold shadow-2xl shadow-primary-500/30 hover:bg-primary-700 hover:-translate-y-1 transition-all active:translate-y-0">
                <i class="fa-solid fa-plus text-sm"></i>
                Criar um Serviço
            </a>
        <?php endif; ?>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-12">
        <!-- Modern Sidebar -->
        <div class="lg:col-span-1">
            <div class="sticky top-24 space-y-10">
                <div class="bg-white rounded-[2.5rem] border border-slate-100 p-8 shadow-2xl shadow-slate-200/50">
                    <h3 class="text-sm font-black text-slate-900 uppercase tracking-widest mb-6">Categorias</h3>
                    <div class="space-y-4">
                        <?php foreach ($categories as $cat): ?>
                            <label class="flex items-center group cursor-pointer">
                                <input type="checkbox" class="w-6 h-6 text-primary-600 bg-slate-50 border-slate-200 rounded-xl focus:ring-primary-500 transition-all">
                                <span class="ml-4 text-slate-600 group-hover:text-primary-600 font-semibold transition-colors text-sm"><?= htmlspecialchars($cat['name']) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="my-10 h-px bg-slate-50"></div>

                    <h3 class="text-sm font-black text-slate-900 uppercase tracking-widest mb-6">Orçamento</h3>
                    <div class="px-2">
                        <input type="range" class="w-full h-1.5 bg-slate-100 rounded-full appearance-none cursor-pointer accent-primary-600">
                        <div class="flex justify-between mt-4 text-[10px] text-slate-400 font-bold uppercase tracking-widest">
                            <span>R$ 10</span>
                            <span>R$ 10k+</span>
                        </div>
                    </div>
                </div>

                <!-- Promo Banner -->
                <div class="bg-gradient-to-br from-indigo-600 to-primary-600 rounded-[2.5rem] p-8 text-white relative overflow-hidden group">
                    <i class="fa-solid fa-rocket absolute -bottom-4 -right-4 text-8xl text-white/10 group-hover:scale-125 transition-transform duration-700"></i>
                    <h4 class="text-xl font-black mb-2 relative z-10">Destaque seu Perfil</h4>
                    <p class="text-white/80 text-xs font-medium mb-6 relative z-10">Ganhe 5x mais visibilidade aparecendo no topo das buscas.</p>
                    <button class="bg-white text-primary-700 px-6 py-3 rounded-2xl text-xs font-black uppercase tracking-widest shadow-xl relative z-10">Saiba Mais</button>
                </div>
            </div>
        </div>

        <!-- Service Grid -->
        <div class="lg:col-span-3">
            <?php if (empty($services)): ?>
                <div class="hero-card border-dashed border-2 py-20 px-8 text-center flex flex-col items-center">
                    <div class="w-24 h-24 bg-slate-50 rounded-full flex items-center justify-center text-slate-200 mb-6">
                        <i class="fa-solid fa-box-open text-4xl"></i>
                    </div>
                    <h3 class="text-2xl font-black text-slate-900 mb-2">Nada por aqui... ainda!</h3>
                    <p class="text-slate-500 font-medium">Seja o pioneiro e publique o primeiro serviço desta categoria.</p>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-8">
                    <?php foreach ($services as $s): ?>
                        <div class="hero-card overflow-hidden group">
                            <!-- Image Area -->
                            <div class="relative aspect-video bg-slate-50 overflow-hidden">
                                <div class="absolute inset-0 bg-gradient-to-tr from-primary-500/10 to-indigo-500/10 group-hover:scale-110 transition-transform duration-700"></div>
                                <div class="absolute top-4 left-4">
                                     <span class="px-4 py-2 bg-white/90 backdrop-blur-md text-primary-700 text-[10px] font-black uppercase tracking-widest rounded-xl shadow-xl border border-white/50">
                                         <?= htmlspecialchars($s['category_name']) ?>
                                     </span>
                                </div>
                                <div class="absolute inset-0 flex items-center justify-center text-slate-200 group-hover:scale-125 transition-transform duration-700 opacity-20">
                                    <i class="fa-solid fa-briefcase text-5xl"></i>
                                </div>
                            </div>
                            
                            <!-- Content Area -->
                            <div class="p-8">
                                <div class="flex items-center gap-3 mb-6">
                                    <div class="w-10 h-10 rounded-full bg-slate-200 overflow-hidden border-2 border-white shadow-lg ring-1 ring-slate-100 profile-shadow">
                                        <?php if ($s['avatar']): ?>
                                            <img src="<?= $s['avatar'] ?>" class="w-full h-full object-cover">
                                        <?php else: ?>
                                            <div class="w-full h-full flex items-center justify-center text-xs font-bold text-slate-400 bg-slate-100"><?= strtoupper(substr($s['first_name'], 0, 1)) ?></div>
                                        <?php endif; ?>
                                    </div>
                                    <span class="text-xs font-bold text-slate-900 tracking-tight"><?= htmlspecialchars($s['first_name'] . ' ' . $s['last_name']) ?></span>
                                    <div class="ml-auto flex items-center gap-1 text-amber-400">
                                        <i class="fa-solid fa-star text-[10px]"></i>
                                        <span class="text-[10px] font-black text-slate-900">4.9</span>
                                    </div>
                                </div>

                                <h4 class="text-xl font-black text-slate-900 leading-tight mb-8 line-clamp-2 min-h-[3.5rem] group-hover:text-primary-600 transition-colors">
                                    <a href="/services/details/<?= $s['slug'] ?>"><?= htmlspecialchars($s['title']) ?></a>
                                </h4>

                                <div class="flex items-center justify-between pt-6 border-t border-slate-50">
                                    <div>
                                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest leading-none mb-1">A partir de</p>
                                        <p class="text-2xl font-black text-slate-900">R$ <?= number_format($s['price'], 2, ',', '.') ?></p>
                                    </div>
                                    <div class="w-12 h-12 bg-primary-50 text-primary-600 rounded-full flex items-center justify-center group-hover:bg-primary-600 group-hover:text-white transition-all shadow-lg group-hover:shadow-primary-500/30">
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
