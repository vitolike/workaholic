<div class="relative overflow-hidden min-h-screen bg-[#fcfdfe]">
    <!-- Background Blobs -->
    <div class="absolute top-0 right-0 w-[600px] h-[600px] bg-primary-100/40 rounded-full mix-blend-multiply filter blur-[120px] opacity-20 animate-blob"></div>
    <div class="absolute -bottom-24 -left-24 w-[600px] h-[600px] bg-indigo-100/40 rounded-full mix-blend-multiply filter blur-[120px] opacity-20 animate-blob animation-delay-4000"></div>

    <section class="max-w-7xl mx-auto px-6 pt-12 pb-24 relative z-10">
        <!-- Breadcrumb -->
        <nav class="flex mb-12" aria-label="Breadcrumb">
          <ol class="inline-flex items-center space-x-1 md:space-x-3 text-[10px] font-black uppercase tracking-widest text-slate-400">
            <li class="inline-flex items-center">
              <a href="/services" class="hover:text-primary-600 transition-colors">Marketplace</a>
            </li>
            <li aria-current="page">
              <div class="flex items-center">
                <i class="fa-solid fa-chevron-right text-[8px] mx-2 opacity-30"></i>
                <span class="text-primary-600"><?= htmlspecialchars($service['category_name']) ?></span>
              </div>
            </li>
          </ol>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 items-start">
            <!-- Main Content (Left) -->
            <div class="lg:col-span-8 space-y-12">
                <div>
                    <h1 class="text-4xl md:text-5xl font-black text-slate-900 leading-[1.1] tracking-tighter mb-8 italic">
                        <?= htmlspecialchars($service['title']) ?>
                    </h1>
                    
                    <!-- Professional Pill Premium -->
                    <div class="flex items-center gap-5 mb-12 p-2 pr-8 bg-white border border-slate-100 rounded-3xl w-max shadow-xl shadow-slate-200/40 group cursor-pointer hover:border-primary-200 transition-all">
                        <div class="w-14 h-14 rounded-2xl bg-slate-50 overflow-hidden shadow-lg group-hover:scale-105 transition-transform">
                             <?php if ($service['avatar']): ?>
                                <img src="<?= $service['avatar'] ?>" class="w-full h-full object-cover">
                            <?php else: ?>
                                <div class="w-full h-full flex items-center justify-center text-xl font-black text-slate-300"><?= strtoupper(substr($service['first_name'], 0, 1)) ?></div>
                            <?php endif; ?>
                        </div>
                        <div>
                            <p class="text-[15px] font-black text-slate-900 leading-none mb-1.5"><?= htmlspecialchars($service['first_name'] . ' ' . $service['last_name']) ?></p>
                            <div class="flex items-center gap-2">
                                <span class="text-[9px] font-black text-primary-600 uppercase tracking-widest bg-primary-50 px-2 py-0.5 rounded-md">Pro Verificado</span>
                                <div class="w-1 h-1 rounded-full bg-slate-300"></div>
                                <span class="text-[9px] font-bold text-slate-400 capitalize"><?= htmlspecialchars($service['headline'] ?? 'Especialista') ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- Showcase Area Premium -->
                    <div class="aspect-[16/9] md:aspect-[21/9] bg-slate-900 rounded-[3.5rem] overflow-hidden mb-12 shadow-[0_32px_128px_-16px_rgba(0,0,0,0.15)] relative group">
                        <div class="absolute inset-0 bg-gradient-to-br from-primary-600/20 to-indigo-900/40 mix-blend-overlay"></div>
                        <img src="https://images.unsplash.com/photo-1498050108023-c5249f4df085?auto=format&fit=crop&w=1200&q=80" class="w-full h-full object-cover opacity-60 group-hover:scale-105 transition-transform duration-1000">
                        <div class="absolute inset-0 flex items-center justify-center">
                            <div class="w-20 h-20 bg-white/10 backdrop-blur-xl border border-white/20 rounded-full flex items-center justify-center text-white scale-0 group-hover:scale-100 transition-transform duration-500">
                                <i class="fa-solid fa-expand text-2xl"></i>
                            </div>
                        </div>
                        <!-- Badges -->
                        <div class="absolute bottom-8 left-8 flex gap-3">
                             <div class="px-4 py-2 bg-slate-900/80 backdrop-blur-md text-white text-[10px] font-black uppercase tracking-widest rounded-xl border border-white/10">Project Showcase</div>
                        </div>
                    </div>

                    <div class="relative">
                        <div class="absolute -left-8 top-0 bottom-0 w-1.5 bg-primary-600/10 rounded-full"></div>
                        <h2 class="text-2xl font-black text-slate-900 mb-6 tracking-tighter italic">Detalhes do Job</h2>
                        <div class="prose prose-slate max-w-none text-slate-600 text-lg leading-[1.8] font-medium whitespace-pre-wrap">
                            <?= htmlspecialchars($service['description']) ?>
                        </div>
                    </div>
                </div>

                <!-- Features Grid -->
                <div class="grid md:grid-cols-2 gap-6 pt-12">
                     <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-xl shadow-slate-200/30 flex gap-4">
                        <div class="w-12 h-12 bg-primary-50 text-primary-600 rounded-2xl flex items-center justify-center text-xl shrink-0">
                            <i class="fa-solid fa-clock-rotate-left"></i>
                        </div>
                        <div>
                             <h4 class="font-black text-slate-900 text-sm mb-1">Entrega Express</h4>
                             <p class="text-xs text-slate-500 font-medium">Estimado em <?= $service['delivery_time_days'] ?> dias úteis.</p>
                        </div>
                     </div>
                     <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-xl shadow-slate-200/30 flex gap-4">
                        <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center text-xl shrink-0">
                            <i class="fa-solid fa-shield-halved"></i>
                        </div>
                        <div>
                             <h4 class="font-black text-slate-900 text-sm mb-1">Garantia Escrow</h4>
                             <p class="text-xs text-slate-500 font-medium">Pagamento protegido até aprovação final.</p>
                        </div>
                     </div>
                </div>
            </div>

            <!-- Sidebar Checkout (Right) -->
            <div class="lg:col-span-4">
                <div class="sticky top-24 space-y-8">
                    <div class="bg-slate-900 rounded-[3.5rem] p-10 text-white shadow-[0_32px_128px_-16px_rgba(30,41,59,0.5)] relative overflow-hidden group">
                        <!-- Background Glow -->
                        <div class="absolute top-0 right-0 w-32 h-32 bg-primary-500/20 blur-[60px]"></div>
                        
                        <div class="relative z-10">
                            <div class="mb-10 text-center">
                                <p class="text-[10px] font-black text-white/40 uppercase tracking-[0.3em] mb-4">Investimento</p>
                                <div class="flex items-center justify-center gap-1">
                                    <span class="text-sm font-black text-white/60 mb-4 tracking-tighter">R$</span>
                                    <span class="text-6xl font-black tracking-tighter italic"><?= number_format($service['price'], 0, ',', '.') ?></span>
                                    <span class="text-xl font-black text-white/40 mt-6 tracking-tighter">,<?= substr(number_format($service['price'], 2, ',', ''), -2) ?></span>
                                </div>
                            </div>

                            <div class="space-y-4 mb-10">
                                <div class="flex items-center justify-between p-4 bg-white/5 border border-white/5 rounded-[1.75rem] group/item hover:bg-white/10 transition-all">
                                    <div class="flex items-center gap-3">
                                        <i class="fa-solid fa-truck-fast text-primary-400"></i>
                                        <span class="text-xs font-bold uppercase tracking-wider">Tempo de Entrega</span>
                                    </div>
                                    <span class="text-xs font-black"><?= $service['delivery_time_days'] ?> Dias</span>
                                </div>
                                <div class="flex items-center justify-between p-4 bg-white/5 border border-white/5 rounded-[1.75rem] group/item hover:bg-white/10 transition-all">
                                    <div class="flex items-center gap-3">
                                        <i class="fa-solid fa-arrows-rotate text-primary-400"></i>
                                        <span class="text-xs font-bold uppercase tracking-wider">Revisões Ilimitadas</span>
                                    </div>
                                    <i class="fa-solid fa-check text-xs text-emerald-400"></i>
                                </div>
                            </div>

                            <div class="space-y-4">
                                <a href="/chat/start/<?= $service['user_id'] ?>?service=<?= $service['id'] ?>" class="flex items-center justify-center w-full px-8 py-6 bg-primary-600 text-white rounded-[2rem] font-black text-sm uppercase tracking-widest shadow-2xl shadow-primary-500/40 hover:bg-white hover:text-slate-900 hover:-translate-y-1.5 transition-all active:translate-y-0">
                                    Contratar Agora
                                    <i class="fa-solid fa-bolt-lightning ml-3 text-xs"></i>
                                </a>
                                <a href="/chat/start/<?= $service['user_id'] ?>" class="flex items-center justify-center w-full px-8 py-5 bg-white/5 border border-white/10 rounded-[2rem] font-black text-[10px] uppercase tracking-widest hover:bg-white/10 transition-all">
                                    Customizar Orçamento
                                </a>
                            </div>
                            
                            <p class="text-[9px] text-center text-white/30 mt-10 uppercase tracking-widest font-black flex items-center justify-center gap-2">
                                <i class="fa-solid fa-lock text-[8px]"></i>
                                Proteção Escrow Ativada
                            </p>
                        </div>
                    </div>

                    <!-- Safety Card Premium -->
                    <div class="bg-emerald-50 border border-emerald-100 rounded-[2.5rem] p-8 flex gap-5">
                        <div class="w-12 h-12 bg-white rounded-2xl flex items-center justify-center text-emerald-600 shadow-xl shadow-emerald-500/10 shrink-0">
                            <i class="fa-solid fa-fingerprint text-xl"></i>
                        </div>
                        <div>
                             <h4 class="font-black text-emerald-900 text-sm mb-2">Segurança Garantida</h4>
                             <p class="text-xs text-emerald-700/80 font-medium leading-[1.6]">
                                O Workaholic segura o seu dinheiro em custódia. O freelancer só recebe quando você der o "OK" final no projeto.
                             </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Reviews Placeholder Premium -->
        <div class="mt-24 pt-24 border-t border-slate-100">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-8 mb-16">
                 <div>
                    <h3 class="text-4xl font-black text-slate-900 tracking-tighter italic mb-4">O que dizem os clientes</h3>
                    <p class="text-slate-500 font-medium italic">Transparência total em cada negociação.</p>
                 </div>
                 <div class="flex items-center gap-4">
                      <div class="px-6 py-3 bg-white border border-slate-100 rounded-2xl shadow-sm">
                           <div class="flex text-amber-500 gap-1">
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                                <i class="fa-solid fa-star"></i>
                           </div>
                      </div>
                 </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                 <div class="bg-white/50 border border-dashed border-slate-200 rounded-[3rem] p-16 text-center md:col-span-3">
                      <div class="w-20 h-20 bg-slate-50 rounded-3xl mx-auto mb-8 flex items-center justify-center text-slate-200">
                          <i class="fa-solid fa-comments text-3xl"></i>
                      </div>
                      <p class="text-slate-400 font-black uppercase tracking-widest text-xs italic">Aguardando os primeiros depoimentos para este serviço</p>
                 </div>
            </div>
        </div>
    </section>
</div>
