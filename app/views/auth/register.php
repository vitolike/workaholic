<section class="min-h-screen pt-24 pb-12 flex items-center justify-center relative overflow-hidden bg-white">
    <!-- Animated Background -->
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-indigo-400 rounded-full mix-blend-multiply filter blur-[120px] opacity-10 animate-blob"></div>
    <div class="absolute bottom-0 left-0 w-[400px] h-[400px] bg-primary-400 rounded-full mix-blend-multiply filter blur-[100px] opacity-10 animate-blob animation-delay-2000"></div>

    <div class="max-w-[540px] w-full mx-auto px-6 z-10 relative">
        <div class="hero-card p-10 md:p-12">
            
            <div class="text-center mb-10">
                <a href="/" class="inline-flex items-center justify-center mb-8 group">
                    <div class="w-12 h-12 bg-primary-600 rounded-2xl flex items-center justify-center text-white shadow-xl shadow-primary-500/40 transition-transform group-hover:scale-110">
                        <i class="fa-solid fa-bolt-lightning text-2xl"></i>
                    </div>
                </a>
                <h1 class="text-3xl font-black text-slate-900 tracking-tighter mb-3 leading-tight">Crie sua Conta Grátis</h1>
                <p class="text-slate-500 font-medium tracking-tight">Junte-se à maior comunidade de trabalho flexível.</p>
            </div>

            <?php if ($this->session->has_userdata('error')): ?>
                <div class="p-4 mb-8 text-xs font-bold text-red-700 rounded-2xl bg-red-50 border border-red-100 flex items-center gap-3">
                    <i class="fa-solid fa-circle-exclamation text-base"></i>
                    <?= htmlspecialchars($this->session->userdata('error')) ?>
                </div>
                <?php $this->session->unset_userdata('error'); ?>
            <?php endif; ?>

            <form class="space-y-6" action="/auth/register" method="POST">
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-3">
                        <label for="first_name" class="block text-xs font-black text-slate-900 uppercase tracking-widest ml-1">Nome</label>
                        <input type="text" name="first_name" id="first_name" class="w-full bg-slate-50 border-2 border-slate-50 text-slate-900 rounded-[1.25rem] px-5 py-3.5 outline-none focus:border-primary-600 focus:bg-white transition-all font-medium" placeholder="João" required>
                    </div>
                    <div class="space-y-3">
                        <label for="last_name" class="block text-xs font-black text-slate-900 uppercase tracking-widest ml-1">Sobrenome</label>
                        <input type="text" name="last_name" id="last_name" class="w-full bg-slate-50 border-2 border-slate-50 text-slate-900 rounded-[1.25rem] px-5 py-3.5 outline-none focus:border-primary-600 focus:bg-white transition-all font-medium" placeholder="Silva" required>
                    </div>
                </div>

                <div class="space-y-3">
                    <label for="email" class="block text-xs font-black text-slate-900 uppercase tracking-widest ml-1">Seu Melhor E-mail</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-primary-600 transition-colors">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <input type="email" name="email" id="email" class="w-full bg-slate-50 border-2 border-slate-50 text-slate-900 rounded-[1.5rem] pl-12 pr-6 py-4 outline-none focus:border-primary-600 focus:bg-white transition-all font-medium" placeholder="voce@exemplo.com" required>
                    </div>
                </div>
                
                <div class="space-y-3">
                    <label for="password" class="block text-xs font-black text-slate-900 uppercase tracking-widest ml-1">Defina uma Senha</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-primary-600 transition-colors">
                            <i class="fa-solid fa-lock"></i>
                        </div>
                        <input type="password" name="password" id="password" placeholder="••••••••" class="w-full bg-slate-50 border-2 border-slate-50 text-slate-900 rounded-[1.5rem] pl-12 pr-6 py-4 outline-none focus:border-primary-600 focus:bg-white transition-all font-medium" required>
                    </div>
                </div>

                <div class="flex items-center ml-1">
                    <label class="flex items-center group cursor-pointer">
                        <input type="checkbox" required class="w-6 h-6 text-primary-600 bg-slate-50 border-slate-200 rounded-xl focus:ring-primary-500 transition-all">
                        <span class="ml-3 text-xs font-bold text-slate-500 group-hover:text-slate-900 transition-colors">
                            Concordo com os <a href="#" class="text-primary-600 border-b border-primary-100">Termos de Uso</a>
                        </span>
                    </label>
                </div>

                <button type="submit" class="w-full bg-slate-900 text-white rounded-[1.5rem] py-5 font-black text-sm uppercase tracking-widest shadow-2xl shadow-slate-900/30 hover:bg-primary-600 hover:-translate-y-1.5 transition-all active:translate-y-0">
                    Criar minha Conta
                    <i class="fa-solid fa-user-plus ml-2"></i>
                </button>
                
                <p class="text-xs font-bold text-slate-400 text-center mt-8">
                    Já faz parte da rede? <a href="/auth/login" class="text-primary-600 hover:text-primary-700 border-b-2 border-primary-600/20 pb-0.5">Faça o login</a>
                </p>
            </form>
        </div>
    </div>
</section>
