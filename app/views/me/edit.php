<section class="max-w-4xl mx-auto p-4 pt-12">
    <div class="mb-8">
        <nav class="flex mb-4" aria-label="Breadcrumb">
          <ol class="inline-flex items-center space-x-1 md:space-x-3 text-sm font-medium text-slate-500">
            <li class="inline-flex items-center">
              <a href="/dashboard" class="hover:text-primary-600 transition-colors">Painel</a>
            </li>
            <li aria-current="page">
              <div class="flex items-center">
                <svg class="w-3 h-3 text-slate-400 mx-1" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                  <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m1 9 4-4-4-4"/>
                </svg>
                <span class="ml-1 md:ml-2">Meus Dados</span>
              </div>
            </li>
          </ol>
        </nav>
        <h1 class="text-3xl font-extrabold text-slate-900 tracking-tight">Configurações de Perfil</h1>
        <p class="text-slate-500 mt-2">Personalize como os outros usuários e empresas veem você na plataforma.</p>
    </div>

    <?php if ($this->session->has_userdata('success')): ?>
        <div class="p-4 mb-6 text-sm text-green-800 rounded-2xl bg-green-50 border border-green-100 flex items-center" role="alert">
          <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
          <span class="font-medium">Pronto!</span> <?= htmlspecialchars($this->session->userdata('success')) ?>
        </div>
        <?php $this->session->unset_userdata('success'); ?>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Sidebar Navigation -->
        <div class="space-y-2">
            <a href="#geral" class="flex items-center px-4 py-3 text-sm font-medium text-primary-700 bg-primary-50 rounded-xl transition-all border border-primary-100">
                Informações Gerais
            </a>
            <a href="#conta" class="flex items-center px-4 py-3 text-sm font-medium text-slate-600 hover:bg-slate-100 rounded-xl transition-all">
                Segurança da Conta
            </a>
            <?php if ($user['account_type'] !== 'professional'): ?>
                <div class="mt-8 p-6 bg-gradient-to-br from-indigo-600 to-primary-700 rounded-3xl text-white shadow-xl shadow-primary-200">
                    <h4 class="font-bold mb-2">Quer trabalhar?</h4>
                    <p class="text-xs font-light text-primary-100 mb-4 leading-relaxed">Transforme seu perfil em uma conta de profissional para publicar serviços e receber propostas.</p>
                    <a href="/me/upgrade_professional" class="block w-full text-center py-2 bg-white text-primary-700 rounded-xl text-xs font-bold hover:scale-105 transition-transform">Quero ser Profissional</a>
                </div>
            <?php else: ?>
                 <div class="mt-8 p-6 bg-slate-900 rounded-3xl text-white">
                    <div class="flex items-center gap-2 text-primary-400 mb-2">
                         <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                         <span class="text-xs font-bold uppercase tracking-widest">Conta Profissional</span>
                    </div>
                    <p class="text-xs font-light text-slate-400 leading-relaxed">Seu perfil está visível no marketplace de talentos.</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Main Form -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-3xl border border-slate-100 shadow-xl shadow-slate-200/50 p-8">
                <form action="/me/edit" method="POST" class="space-y-8">
                    <!-- Section: Dados Pessoais -->
                    <div>
                        <h2 class="text-xl font-bold text-slate-900 mb-6 flex items-center">
                            <span class="w-8 h-8 rounded-lg bg-primary-100 text-primary-600 flex items-center justify-center mr-3 text-sm">01</span>
                            Dados Pessoais
                        </h2>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block mb-2 text-sm font-medium text-slate-700">Primeiro Nome</label>
                                <input type="text" name="first_name" value="<?= htmlspecialchars($user['first_name']) ?>" class="bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-primary-500 focus:border-primary-500 block w-full p-3 outline-none transition-all" required>
                            </div>
                            <div>
                                <label class="block mb-2 text-sm font-medium text-slate-700">Último Nome</label>
                                <input type="text" name="last_name" value="<?= htmlspecialchars($user['last_name']) ?>" class="bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-primary-500 focus:border-primary-500 block w-full p-3 outline-none transition-all" required>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block mb-2 text-sm font-medium text-slate-700">Headline Profissional</label>
                                <input type="text" name="headline" value="<?= htmlspecialchars($user['headline'] ?? '') ?>" placeholder="Ex: Desenvolvedor Fullstack Sênior | UX Designer" class="bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-primary-500 focus:border-primary-500 block w-full p-3 outline-none transition-all">
                            </div>
                        </div>
                    </div>

                    <hr class="border-slate-100">

                    <!-- Section: Localização e Bio -->
                    <div>
                        <h2 class="text-xl font-bold text-slate-900 mb-6 flex items-center">
                             <span class="w-8 h-8 rounded-lg bg-primary-100 text-primary-600 flex items-center justify-center mr-3 text-sm">02</span>
                             Sobre Você
                        </h2>
                        <div class="space-y-6">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label class="block mb-2 text-sm font-medium text-slate-700">Cidade</label>
                                    <input type="text" name="city" value="<?= htmlspecialchars($user['city'] ?? '') ?>" class="bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-primary-500 focus:border-primary-500 block w-full p-3 outline-none transition-all">
                                </div>
                                <div>
                                    <label class="block mb-2 text-sm font-medium text-slate-700">Estado</label>
                                    <input type="text" name="state" value="<?= htmlspecialchars($user['state'] ?? '') ?>" class="bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-primary-500 focus:border-primary-500 block w-full p-3 outline-none transition-all">
                                </div>
                            </div>
                            <div>
                                <label class="block mb-2 text-sm font-medium text-slate-700">Telefone</label>
                                <input type="text" name="phone" value="<?= htmlspecialchars($user['phone'] ?? '') ?>" class="bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-primary-500 focus:border-primary-500 block w-full p-3 outline-none transition-all">
                            </div>
                            <div>
                                <label class="block mb-2 text-sm font-medium text-slate-700">Resumo Profissional / Bio</label>
                                <textarea name="bio" rows="5" class="bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-xl focus:ring-primary-500 focus:border-primary-500 block w-full p-3 outline-none transition-all" placeholder="Conte um pouco sobre sua trajetória e habilidades..."><?= htmlspecialchars($user['bio'] ?? '') ?></textarea>
                            </div>
                        </div>
                    </div>

                    <div class="pt-6 flex justify-end">
                         <button type="submit" class="px-8 py-3 bg-primary-600 text-white rounded-xl font-bold hover:bg-primary-700 transition-all shadow-xl shadow-primary-500/30 transform hover:-translate-y-0.5 active:translate-y-0">Salvar Alterações</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
