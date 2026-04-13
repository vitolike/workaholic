<section class="max-w-screen-xl mx-auto p-4 pt-12">
    <div class="mb-10">
        <h1 class="text-4xl font-extrabold text-slate-900 tracking-tight">Talentos & Especialistas</h1>
        <p class="text-slate-500 mt-2 text-lg">Encontre os melhores profissionais do Brasil para o seu projeto.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        <!-- Filters -->
        <div class="lg:col-span-1 space-y-6">
            <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
                <h3 class="text-xs font-bold text-slate-400 uppercase tracking-widest mb-4">Competências</h3>
                <div class="space-y-2">
                    <?php foreach($categories as $cat): ?>
                        <label class="flex items-center text-sm text-slate-600 cursor-pointer hover:text-primary-600 transition-colors">
                            <input type="checkbox" class="w-4 h-4 rounded border-slate-300 text-primary-600 focus:ring-primary-500">
                            <span class="ml-3"><?= htmlspecialchars($cat['name']) ?></span>
                        </label>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- Professionals Grid -->
        <div class="lg:col-span-3">
             <?php if (empty($professionals)): ?>
                <div class="bg-white rounded-[2.5rem] border border-slate-100 p-12 text-center">
                    <h3 class="text-xl font-bold text-slate-900">Nenhum profissional encontrado</h3>
                    <p class="text-slate-500 mt-2 text-sm">Seja o primeiro a se tornar um profissional!</p>
                    <a href="/me/edit" class="mt-6 inline-block px-6 py-3 bg-primary-600 text-white font-bold rounded-xl">Ativar meu Perfil</a>
                </div>
            <?php else: ?>
                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                    <?php foreach ($professionals as $p): ?>
                        <div class="bg-white rounded-[2.5rem] border border-slate-100 p-6 hover:shadow-2xl hover:shadow-primary-500/5 transition-all duration-500 group relative overflow-hidden">
                            <div class="absolute top-0 right-0 p-4">
                                <div class="flex items-center gap-1 bg-amber-50 text-amber-600 px-2 py-1 rounded-lg text-[10px] font-black">
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                    <?= number_format($p['rating_average'], 1) ?>
                                </div>
                            </div>
                            <div class="flex flex-col items-center text-center">
                                <div class="w-24 h-24 rounded-3xl bg-slate-50 border-4 border-white shadow-xl mb-4 overflow-hidden ring-1 ring-slate-100 transform group-hover:scale-105 transition-transform duration-500">
                                     <?php if ($p['avatar']): ?>
                                        <img src="<?= $p['avatar'] ?>" class="w-full h-full object-cover">
                                    <?php else: ?>
                                        <div class="w-full h-full flex items-center justify-center text-2xl font-black text-slate-300"><?= strtoupper(substr($p['first_name'], 0, 1)) ?></div>
                                    <?php endif; ?>
                                </div>
                                <h4 class="text-lg font-bold text-slate-900 mb-1 group-hover:text-primary-600 transition-colors"><?= htmlspecialchars($p['first_name'] . ' ' . $p['last_name']) ?></h4>
                                <p class="text-xs font-bold text-primary-600 uppercase tracking-widest mb-4"><?= htmlspecialchars($p['profession_title'] ?? 'Especialista') ?></p>
                                
                                <div class="flex gap-2 mb-6">
                                     <span class="px-2 py-0.5 bg-slate-50 text-slate-500 text-[10px] font-bold rounded-md border border-slate-100"><?= htmlspecialchars($p['category_name'] ?? 'Geral') ?></span>
                                     <span class="px-2 py-0.5 bg-slate-50 text-slate-500 text-[10px] font-bold rounded-md border border-slate-100"><?= $p['total_jobs_done'] ?> jobs</span>
                                </div>

                                <a href="/professionals/details/<?= $p['username'] ?>" class="w-full py-3 bg-slate-900 text-white text-xs font-bold rounded-xl hover:bg-primary-600 transition-all transform active:scale-95">Ver Perfil Completo</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>
