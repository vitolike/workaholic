<div class="relative overflow-hidden min-h-screen bg-[#fcfdfe]">
    <!-- Animated Blobs -->
    <div class="absolute top-0 left-0 w-[500px] h-[500px] bg-primary-100/50 rounded-full mix-blend-multiply filter blur-[120px] opacity-30 animate-blob"></div>
    <div class="absolute bottom-0 right-0 w-[500px] h-[500px] bg-indigo-100/50 rounded-full mix-blend-multiply filter blur-[120px] opacity-30 animate-blob animation-delay-2000"></div>

    <section class="max-w-7xl mx-auto px-6 pt-12 pb-24 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
            
            <!-- Left Profile Card -->
            <div class="lg:col-span-4 sticky top-24">
                <div class="bg-white/70 backdrop-blur-3xl border border-white/40 shadow-[0_32px_128px_-16px_rgba(0,0,0,0.08)] rounded-[3.5rem] p-10 text-center relative overflow-hidden group">
                    <!-- Top accent -->
                    <div class="absolute top-0 left-0 right-0 h-32 bg-gradient-to-br from-primary-600 to-indigo-700 opacity-5 group-hover:opacity-10 transition-opacity"></div>
                    
                    <div class="relative z-10">
                        <div class="w-36 h-36 rounded-[3rem] bg-white p-2 mx-auto mb-8 shadow-2xl relative">
                            <div class="w-full h-full rounded-[2.5rem] bg-slate-50 border border-slate-100 overflow-hidden ring-4 ring-white shadow-inner">
                                <?php if ($p['avatar']): ?>
                                    <img src="<?= $p['avatar'] ?>" class="w-full h-full object-cover">
                                <?php else: ?>
                                    <div class="w-full h-full flex items-center justify-center text-4xl font-black text-slate-300">
                                        <?= strtoupper(substr($p['first_name'], 0, 1)) ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <!-- Active Status -->
                            <div class="absolute -bottom-1 -right-1 w-10 h-10 bg-emerald-500 border-4 border-white rounded-2xl flex items-center justify-center text-white shadow-lg">
                                <i class="fa-solid fa-check text-xs"></i>
                            </div>
                        </div>

                        <h1 class="text-3xl font-black text-slate-900 tracking-tighter leading-tight mb-3">
                            <?= htmlspecialchars($p['first_name'] . ' ' . $p['last_name']) ?>
                        </h1>
                        
                        <div class="inline-flex items-center gap-2 px-4 py-1.5 bg-primary-600 text-white rounded-2xl text-[10px] font-black uppercase tracking-[0.2em] mb-10 shadow-lg shadow-primary-500/20">
                            <?= htmlspecialchars($p['profession_title'] ?? 'Freelancer Expert') ?>
                        </div>

                        <div class="grid grid-cols-2 gap-6 mb-10 text-left">
                            <div class="p-6 bg-slate-50/50 rounded-3xl border border-slate-100/50">
                                <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-2">Preço/Hora</p>
                                <p class="text-xl font-black text-slate-900">R$ <?= number_format($p['hourly_rate'] ?? 0, 2, ',', '.') ?></p>
                            </div>
                            <div class="p-6 bg-slate-50/50 rounded-3xl border border-slate-100/50">
                                <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-2">Avaliação</p>
                                <div class="flex items-center gap-2">
                                    <span class="text-xl font-black text-slate-900"><?= number_format($p['rating_average'], 1) ?></span>
                                    <div class="flex text-amber-500 text-[10px]">
                                        <i class="fa-solid fa-star"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <a href="/chat/start/<?= $p['user_id'] ?>" class="flex items-center justify-center w-full px-8 py-5 bg-slate-900 text-white rounded-[2.25rem] font-black text-sm uppercase tracking-widest hover:bg-primary-600 transition-all shadow-2xl shadow-slate-900/10 active:translate-y-1">
                                <i class="fa-solid fa-paper-plane mr-3 text-xs"></i>
                                Enviar Mensagem
                            </a>
                            <button class="w-full py-4 text-slate-400 font-bold text-xs uppercase tracking-widest hover:text-slate-900 transition-colors">
                                <i class="fa-solid fa-share-nodes mr-2"></i>
                                Compartilhar Perfil
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Info Box -->
                <div class="mt-8 bg-white/50 backdrop-blur-xl border border-white/40 shadow-xl rounded-[2.5rem] p-8 flex items-center gap-5">
                    <div class="w-14 h-14 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center text-xl shadow-inner">
                        <i class="fa-solid fa-location-dot"></i>
                    </div>
                    <div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Residência</p>
                        <p class="text-[15px] font-bold text-slate-700"><?= htmlspecialchars($p['city'] ?? 'São Paulo') ?>, <?= $p['state'] ?? 'SP' ?></p>
                    </div>
                </div>
            </div>

            <!-- Right Content -->
            <div class="lg:col-span-8 space-y-12">
                <!-- Bio -->
                <div class="bg-white rounded-[3.5rem] border border-slate-100 shadow-2xl p-12">
                    <div class="flex items-center gap-3 mb-8">
                        <div class="w-1.5 h-8 bg-primary-600 rounded-full"></div>
                        <h2 class="text-3xl font-black text-slate-900 tracking-tighter">História</h2>
                    </div>
                    <div class="text-lg text-slate-600 leading-[1.8] font-medium whitespace-pre-wrap italic">
                        "<?= htmlspecialchars($p['bio'] ?? 'Nenhuma biografia disponível para este profissional.') ?>"
                    </div>
                    
                    <div class="mt-12 flex flex-wrap gap-3">
                        <span class="px-5 py-2.5 bg-slate-50 border border-slate-100 rounded-2xl text-xs font-bold text-slate-600">UI/UX Design</span>
                        <span class="px-5 py-2.5 bg-slate-50 border border-slate-100 rounded-2xl text-xs font-bold text-slate-600">Figma</span>
                        <span class="px-5 py-2.5 bg-slate-50 border border-slate-100 rounded-2xl text-xs font-bold text-slate-600">TailwindCSS</span>
                        <span class="px-5 py-2.5 bg-slate-50 border border-slate-100 rounded-2xl text-xs font-bold text-slate-600">Next.js</span>
                    </div>
                </div>

                <!-- Services -->
                <div class="space-y-8">
                    <div class="flex items-center justify-between px-4">
                        <div class="flex items-center gap-3">
                            <div class="w-1.5 h-8 bg-indigo-600 rounded-full"></div>
                            <h2 class="text-3xl font-black text-slate-900 tracking-tighter">Serviços</h2>
                        </div>
                        <span class="text-xs font-black text-slate-400 uppercase tracking-widest"><?= count($services) ?> Ativos</span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <?php if (empty($services)): ?>
                            <div class="md:col-span-2 bg-slate-50 border border-dashed border-slate-200 rounded-[3rem] p-20 text-center">
                                <i class="fa-solid fa-ghost text-4xl text-slate-200 mb-4"></i>
                                <p class="text-slate-400 font-bold italic">Nenhum serviço publicado ainda.</p>
                            </div>
                        <?php else: ?>
                            <?php foreach($services as $s): ?>
                                <a href="/services/view/<?= $s['slug'] ?>" class="group bg-white rounded-[3rem] border border-slate-100 p-8 hover:shadow-[0_32px_64px_-12px_rgba(0,0,0,0.06)] transition-all duration-500 transform hover:-translate-y-2 relative overflow-hidden">
                                    <div class="absolute top-0 right-0 w-32 h-32 bg-primary-500/5 -mr-16 -mt-16 rounded-full group-hover:scale-150 transition-transform duration-700"></div>
                                    
                                    <div class="flex items-center justify-between mb-8">
                                        <div class="w-14 h-14 bg-primary-50 text-primary-600 rounded-2xl flex items-center justify-center text-xl shadow-inner group-hover:bg-primary-600 group-hover:text-white transition-all duration-500">
                                            <i class="fa-solid fa-bolt-lightning"></i>
                                        </div>
                                        <span class="text-[10px] font-black text-slate-300 uppercase tracking-widest">Rapid Job</span>
                                    </div>
                                    
                                    <h4 class="text-xl font-black text-slate-900 mb-4 tracking-tight group-hover:text-primary-600 transition-colors"><?= htmlspecialchars($s['title']) ?></h4>
                                    
                                    <div class="flex items-end justify-between pt-6 border-t border-slate-50">
                                        <div>
                                            <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">A partir de</p>
                                            <p class="text-2xl font-black text-slate-900 tracking-tighter">R$ <?= number_format($s['price'], 2, ',', '.') ?></p>
                                        </div>
                                        <div class="w-10 h-10 rounded-xl bg-slate-50 flex items-center justify-center text-slate-400 group-hover:bg-primary-600 group-hover:text-white transition-all shadow-lg shadow-slate-200/50">
                                            <i class="fa-solid fa-arrow-right text-xs"></i>
                                        </div>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Reviews Section -->
                <div class="bg-indigo-900 rounded-[4rem] p-16 text-white relative overflow-hidden">
                    <div class="absolute top-0 right-0 w-[400px] h-[400px] bg-primary-500/10 rounded-full blur-[100px]"></div>
                    <div class="relative z-10 text-center">
                        <div class="w-20 h-20 bg-white/10 backdrop-blur-md rounded-3xl mx-auto mb-8 flex items-center justify-center border border-white/10 shadow-2xl">
                            <i class="fa-solid fa-star text-amber-400 text-3xl"></i>
                        </div>
                        <h2 class="text-4xl font-black tracking-tighter mb-4 italic">Reputação Impecável</h2>
                        <p class="text-indigo-200 font-medium text-lg max-w-lg mx-auto mb-12">
                            Baseado em experiências reais de quem já trabalhou com <?= htmlspecialchars($p['first_name']) ?>.
                        </p>
                        
                        <div class="bg-white/5 backdrop-blur-sm border border-white/5 rounded-[2.5rem] p-12">
                            <p class="text-indigo-300 font-bold italic text-lg uppercase tracking-widest">Aguardando as primeiras avaliações</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
