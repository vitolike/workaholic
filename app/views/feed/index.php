<div class="relative overflow-hidden">
    <!-- Background Blobs -->
    <div class="absolute top-0 -left-4 w-96 h-96 bg-primary-400 rounded-full mix-blend-multiply filter blur-[128px] opacity-10 animate-blob"></div>
    <div class="absolute top-1/2 -right-4 w-96 h-96 bg-indigo-400 rounded-full mix-blend-multiply filter blur-[128px] opacity-10 animate-blob animation-delay-2000"></div>

    <section class="max-w-screen-xl mx-auto p-4 pt-10 relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
            
            <!-- Left Sidebar: Profile Summary -->
            <div class="hidden lg:block lg:col-span-3 space-y-6">
                <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-xl shadow-slate-200/50 overflow-hidden group">
                    <div class="h-24 bg-gradient-to-br from-primary-600 via-indigo-600 to-primary-700 relative overflow-hidden">
                        <div class="absolute inset-0 opacity-20 bg-[radial-gradient(circle_at_center,_var(--tw-gradient-stops))] from-white via-transparent to-transparent scale-150 animate-pulse"></div>
                    </div>
                    <div class="px-6 pb-8 -mt-12 text-center relative z-10">
                        <div class="w-24 h-24 rounded-3xl bg-white p-1.5 mx-auto shadow-2xl mb-4 group-hover:scale-105 transition-transform duration-500">
                             <div class="w-full h-full rounded-[1.25rem] bg-slate-50 flex items-center justify-center text-3xl font-black text-slate-300 overflow-hidden ring-1 ring-slate-100">
                                 <?php if ($this->session->has_userdata('avatar')): ?>
                                    <img src="<?= $this->session->userdata('avatar') ?>" class="w-full h-full object-cover">
                                 <?php else: ?>
                                    <?= strtoupper(substr($this->session->userdata('first_name'), 0, 1)) ?>
                                 <?php endif; ?>
                             </div>
                        </div>
                        <h3 class="font-black text-slate-900 text-lg tracking-tight"><?= htmlspecialchars($this->session->userdata('first_name')) ?></h3>
                        <p class="text-[10px] text-primary-600 font-black uppercase tracking-[0.2em] mt-2 inline-block px-3 py-1 bg-primary-50 rounded-full">Conectado</p>
                        
                        <div class="mt-8 pt-8 border-t border-slate-50 space-y-5 text-left">
                            <div class="flex justify-between items-center group/item cursor-pointer">
                                <span class="text-xs font-bold text-slate-400 group-hover/item:text-slate-600 transition-colors">Visualizações</span>
                                <span class="text-sm font-black text-primary-600 bg-primary-50 px-2 py-0.5 rounded-md">42</span>
                            </div>
                            <div class="flex justify-between items-center group/item cursor-pointer">
                                <span class="text-xs font-bold text-slate-400 group-hover/item:text-slate-600 transition-colors">Impressões</span>
                                <span class="text-sm font-black text-primary-600 bg-primary-50 px-2 py-0.5 rounded-md">128</span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-xl shadow-slate-200/40 p-6">
                     <h4 class="text-[11px] font-black text-slate-400 uppercase tracking-[0.15em] mb-6 flex items-center gap-2">
                        <i class="fa-solid fa-hashtag text-primary-500"></i>
                        Meus Grupos
                     </h4>
                     <div class="space-y-2">
                          <a href="#" class="flex items-center gap-3 px-3 py-2.5 text-xs font-bold text-slate-600 hover:bg-primary-50 hover:text-primary-600 rounded-2xl transition-all group">
                                <span class="w-1.5 h-1.5 rounded-full bg-slate-200 group-hover:bg-primary-500 transition-colors"></span>
                                tecnologia
                          </a>
                          <a href="#" class="flex items-center gap-3 px-3 py-2.5 text-xs font-bold text-slate-600 hover:bg-primary-50 hover:text-primary-600 rounded-2xl transition-all group">
                                <span class="w-1.5 h-1.5 rounded-full bg-slate-200 group-hover:bg-primary-500 transition-colors"></span>
                                freelancers-br
                          </a>
                          <a href="#" class="flex items-center gap-3 px-3 py-2.5 text-xs font-bold text-slate-600 hover:bg-primary-50 hover:text-primary-600 rounded-2xl transition-all group">
                                <span class="w-1.5 h-1.5 rounded-full bg-slate-200 group-hover:bg-primary-500 transition-colors"></span>
                                design-criativo
                          </a>
                     </div>
                </div>
            </div>

            <!-- Middle Content: Feed -->
            <div class="lg:col-span-6 space-y-8">
                <!-- Create Post Card -->
                <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-2xl shadow-primary-500/5 p-8 group">
                    <div class="flex gap-5 mb-6">
                        <div class="w-12 h-12 rounded-2xl bg-slate-50 border border-slate-100 flex items-center justify-center text-slate-300 shrink-0 shadow-inner">
                             <?= strtoupper(substr($this->session->userdata('first_name'), 0, 1)) ?>
                        </div>
                        <button data-modal-target="post-modal" data-modal-toggle="post-modal" class="w-full text-left px-6 py-4 bg-slate-50 border border-slate-100 rounded-3xl text-slate-400 text-sm font-medium hover:bg-white hover:border-primary-200 hover:shadow-lg hover:shadow-primary-500/5 transition-all outline-none">
                            No que você está pensando, <?= htmlspecialchars($this->session->userdata('first_name')) ?>?
                        </button>
                    </div>
                    <div class="flex gap-3 pt-4 border-t border-slate-50">
                        <button class="flex-1 flex items-center justify-center gap-2.5 px-4 py-3 text-xs font-bold text-slate-600 hover:bg-blue-50 hover:text-blue-600 rounded-2xl transition-all">
                             <div class="w-8 h-8 rounded-xl bg-blue-100/50 flex items-center justify-center text-blue-500">
                                <i class="fa-solid fa-image"></i>
                             </div>
                             Foto
                        </button>
                        <button class="flex-1 flex items-center justify-center gap-2.5 px-4 py-3 text-xs font-bold text-slate-600 hover:bg-emerald-50 hover:text-emerald-600 rounded-2xl transition-all text-nowrap">
                             <div class="w-8 h-8 rounded-xl bg-emerald-100/50 flex items-center justify-center text-emerald-500">
                                <i class="fa-solid fa-fire-flame-curved"></i>
                             </div>
                             Serviço
                        </button>
                    </div>
                </div>

                <!-- Posts Stream -->
                <div class="space-y-8">
                    <?php if (empty($posts)): ?>
                        <div class="bg-white rounded-[2.5rem] border border-dashed border-slate-200 p-20 text-center">
                            <i class="fa-solid fa-ghost text-5xl text-slate-200 mb-6"></i>
                            <p class="text-slate-400 font-bold italic">O feed está silencioso no momento...</p>
                        </div>
                    <?php endif; ?>

                    <?php foreach ($posts as $post): ?>
                        <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-xl shadow-slate-200/30 overflow-hidden transform transition-all duration-500 hover:shadow-2xl">
                            <div class="p-8">
                                <div class="flex justify-between items-start mb-6">
                                    <div class="flex gap-4">
                                        <div class="w-14 h-14 rounded-2xl bg-slate-50 border border-slate-100 overflow-hidden shrink-0 shadow-lg shadow-slate-200/50">
                                             <?php if ($post['avatar']): ?>
                                                <img src="<?= $post['avatar'] ?>" class="w-full h-full object-cover">
                                             <?php else: ?>
                                                <div class="w-full h-full flex items-center justify-center font-black text-xl text-slate-300"><?= strtoupper(substr($post['first_name'], 0, 1)) ?></div>
                                             <?php endif; ?>
                                        </div>
                                        <div>
                                            <h4 class="font-black text-slate-900 tracking-tight leading-tight"><?= htmlspecialchars($post['first_name'] . ' ' . $post['last_name']) ?></h4>
                                            <p class="text-[10px] text-primary-600 font-black uppercase tracking-widest mt-1"><?= htmlspecialchars($post['headline'] ?? 'Usuário Workaholic') ?></p>
                                            <div class="flex items-center gap-2 mt-1.5">
                                                <div class="w-1 h-1 rounded-full bg-slate-300"></div>
                                                <p class="text-[9px] text-slate-400 font-bold uppercase tracking-tighter"><?= date('d M \à\s H:i', strtotime($post['created_at'])) ?></p>
                                            </div>
                                        </div>
                                    </div>
                                    <button class="w-10 h-10 rounded-xl bg-slate-50 text-slate-400 hover:bg-slate-100 hover:text-slate-900 transition-all flex items-center justify-center">
                                        <i class="fa-solid fa-ellipsis-vertical"></i>
                                    </button>
                                </div>
                                <div class="text-slate-700 text-[15px] leading-[1.6] whitespace-pre-wrap font-medium">
                                    <?= htmlspecialchars($post['content']) ?>
                                </div>
                            </div>
                            
                            <div class="px-8 py-5 flex items-center justify-between border-t border-slate-50 bg-slate-50/30">
                                <div class="flex gap-8">
                                    <button class="flex items-center gap-2 text-xs font-black text-slate-400 hover:text-primary-600 transition-all group">
                                         <div class="w-8 h-8 rounded-xl bg-white border border-slate-100 flex items-center justify-center group-hover:bg-primary-50 group-hover:border-primary-100 transition-all">
                                            <i class="fa-solid fa-heart text-slate-300 group-hover:text-primary-600"></i>
                                         </div>
                                         <?= $post['likes_count'] ?>
                                    </button>
                                    <button class="flex items-center gap-2 text-xs font-black text-slate-400 hover:text-indigo-600 transition-all group">
                                         <div class="w-8 h-8 rounded-xl bg-white border border-slate-100 flex items-center justify-center group-hover:bg-indigo-50 group-hover:border-indigo-100 transition-all">
                                            <i class="fa-solid fa-comment text-slate-300 group-hover:text-indigo-600"></i>
                                         </div>
                                         <?= $post['comments_count'] ?>
                                    </button>
                                </div>
                                <button class="w-8 h-8 rounded-xl bg-white border border-slate-100 flex items-center justify-center text-slate-300 hover:text-primary-600 hover:border-primary-100 transition-all">
                                     <i class="fa-solid fa-share-nodes text-xs"></i>
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <!-- Right Sidebar: Recommendations -->
            <div class="hidden lg:block lg:col-span-3 space-y-8">
                <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-xl shadow-slate-200/50 p-8">
                    <h4 class="text-[11px] font-black text-slate-400 uppercase tracking-[0.2em] mb-8">Destaques</h4>
                    <div class="space-y-8">
                        <?php foreach ($recommended as $rec): ?>
                            <div class="flex items-center gap-4 group cursor-pointer">
                                <div class="w-12 h-12 rounded-[1.25rem] bg-slate-50 border border-slate-100 overflow-hidden shrink-0 shadow-md group-hover:shadow-lg transition-all duration-300">
                                     <?php if ($rec['avatar']): ?>
                                        <img src="<?= $rec['avatar'] ?>" class="w-full h-full object-cover">
                                     <?php else: ?>
                                        <div class="w-full h-full flex items-center justify-center font-black text-slate-300 text-sm"><?= strtoupper(substr($rec['first_name'], 0, 1)) ?></div>
                                     <?php endif; ?>
                                </div>
                                <div class="min-w-0">
                                    <h5 class="text-xs font-black text-slate-900 truncate group-hover:text-primary-600 transition-colors"><?= htmlspecialchars($rec['first_name'] . ' ' . $rec['last_name']) ?></h5>
                                    <p class="text-[9px] text-slate-400 font-bold truncate leading-none mt-1.5 uppercase tracking-wider"><?= htmlspecialchars($rec['profession_title'] ?? 'Especialista') ?></p>
                                </div>
                                <button class="ml-auto w-8 h-8 rounded-xl bg-slate-900 text-white hover:bg-primary-600 transition-all flex items-center justify-center shadow-lg shadow-slate-900/10">
                                    <i class="fa-solid fa-plus text-[10px]"></i>
                                </button>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <button class="w-full mt-10 py-3 border border-slate-100 rounded-2xl text-[10px] font-black text-slate-400 uppercase tracking-widest hover:bg-primary-50 hover:text-primary-600 hover:border-primary-100 transition-all">Ver mais talentos</button>
                </div>

                <!-- Footer Small -->
                <div class="px-8 text-[10px] text-slate-400 font-bold">
                     <div class="flex flex-wrap gap-x-5 gap-y-3 mb-6">
                         <a href="#" class="hover:text-primary-600 transition-colors">Sobre</a>
                         <a href="#" class="hover:text-primary-600 transition-colors">Normas</a>
                         <a href="#" class="hover:text-primary-600 transition-colors">Ajuda</a>
                     </div>
                     <p class="opacity-50 tracking-tighter uppercase italic">© 2026 Workaholic • Feito para você.</p>
                </div>
            </div>
        </div>
    </section>
</div>

<!-- Create Post Modal -->
<div id="post-modal" tabindex="-1" aria-hidden="true" class="fixed top-0 left-0 right-0 z-[60] hidden w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full">
    <div class="relative w-full max-w-lg max-h-full">
        <!-- Modal content -->
        <div class="relative bg-white rounded-[3rem] shadow-[0_32px_128px_-16px_rgba(0,0,0,0.15)] overflow-hidden border border-white">
            <!-- Modal header -->
            <div class="flex items-center justify-between p-6 border-b border-slate-50">
                <h3 class="text-xl font-black text-slate-900 tracking-tight">Criar Publicação</h3>
                <button type="button" class="w-10 h-10 flex justify-center items-center text-slate-400 hover:bg-slate-50 hover:text-slate-900 rounded-2xl transition-all" data-modal-hide="post-modal">
                    <i class="fa-solid fa-xmark text-lg"></i>
                </button>
            </div>
            <!-- Modal body -->
            <form action="/feed/create" method="POST" class="p-8">
                <div class="flex items-center gap-4 mb-8">
                    <div class="w-14 h-14 rounded-2xl bg-primary-50 border border-primary-100 flex items-center justify-center font-black text-primary-600 shadow-inner">
                        <?= strtoupper(substr($this->session->userdata('first_name'), 0, 1)) ?>
                    </div>
                    <div>
                        <p class="text-[15px] font-black text-slate-900 leading-tight"><?= htmlspecialchars($this->session->userdata('first_name')) ?></p>
                        <div class="inline-flex items-center gap-1.5 px-2.5 py-1 bg-slate-50 text-[10px] font-black text-slate-500 uppercase tracking-widest rounded-lg border border-slate-100 mt-1">
                            <i class="fa-solid fa-earth-americas text-[9px]"></i>
                            Público
                        </div>
                    </div>
                </div>
                <textarea name="content" rows="6" class="block w-full text-lg font-medium text-slate-900 bg-transparent placeholder:text-slate-300 resize-none outline-none border-none p-0 focus:ring-0" placeholder="No que você está pensando?" required></textarea>
                
                <!-- Modal footer -->
                <div class="flex items-center justify-between mt-10 pt-8 border-t border-slate-50">
                    <div class="flex gap-2">
                         <button type="button" class="w-11 h-11 flex items-center justify-center rounded-2xl text-slate-400 hover:bg-blue-50 hover:text-blue-500 transition-all">
                             <i class="fa-solid fa-image text-lg"></i>
                         </button>
                         <button type="button" class="w-11 h-11 flex items-center justify-center rounded-2xl text-slate-400 hover:bg-amber-50 hover:text-amber-500 transition-all">
                             <i class="fa-solid fa-face-smile text-lg"></i>
                         </button>
                    </div>
                    <button type="submit" class="px-10 py-4 bg-primary-600 text-white rounded-[1.5rem] font-black text-sm uppercase tracking-widest shadow-2xl shadow-primary-500/40 hover:bg-primary-700 hover:-translate-y-1 transition-all active:translate-y-0">Publicar</button>
                </div>
            </form>
        </div>
    </div>
</div>
