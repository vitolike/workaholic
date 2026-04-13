<section class="min-h-screen pt-24 pb-12 flex items-center justify-center relative overflow-hidden bg-white">
    <!-- Animated Background -->
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-primary-400 rounded-full mix-blend-multiply filter blur-[120px] opacity-10 animate-blob"></div>
    <div class="absolute bottom-0 right-0 w-[400px] h-[400px] bg-indigo-400 rounded-full mix-blend-multiply filter blur-[100px] opacity-10 animate-blob animation-delay-2000"></div>

    <div class="max-w-[480px] w-full mx-auto px-6 z-10 relative">
        <div class="hero-card p-10 md:p-12">
            
            <div class="text-center mb-10">
                <a href="/" class="inline-flex items-center justify-center mb-8 group">
                    <div class="w-12 h-12 bg-primary-600 rounded-2xl flex items-center justify-center text-white shadow-xl shadow-primary-500/40 transition-transform group-hover:scale-110">
                        <i class="fa-solid fa-bolt-lightning text-2xl"></i>
                    </div>
                </a>
                <h1 class="text-3xl font-black text-slate-900 tracking-tighter mb-3 leading-tight">Que bom ver você de novo!</h1>
                <p class="text-slate-500 font-medium tracking-tight">Insira suas credenciais para acessar o Workaholic.</p>
            </div>

            <?php if ($this->session->has_userdata('error')): ?>
                <div class="p-4 mb-8 text-xs font-bold text-red-700 rounded-2xl bg-red-50 border border-red-100 flex items-center gap-3">
                    <i class="fa-solid fa-circle-exclamation text-base"></i>
                    <?= htmlspecialchars($this->session->userdata('error')) ?>
                </div>
                <?php $this->session->unset_userdata('error'); ?>
            <?php endif; ?>

            <?php if ($this->session->has_userdata('success')): ?>
                <div class="p-4 mb-8 text-xs font-bold text-emerald-700 rounded-2xl bg-emerald-50 border border-emerald-100 flex items-center gap-3">
                    <i class="fa-solid fa-circle-check text-base"></i>
                    <?= htmlspecialchars($this->session->userdata('success')) ?>
                </div>
                <?php $this->session->unset_userdata('success'); ?>
            <?php endif; ?>

            <form class="space-y-8" action="/auth/login" method="POST">
                <div class="space-y-3">
                    <label for="email" class="block text-xs font-black text-slate-900 uppercase tracking-widest ml-1">Seu E-mail</label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-primary-600 transition-colors">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <input type="email" name="email" id="email" class="w-full bg-slate-50 border-2 border-slate-50 text-slate-900 rounded-[1.5rem] pl-12 pr-6 py-4 outline-none focus:border-primary-600 focus:bg-white transition-all font-medium" placeholder="exemplo@workaholic.com" required>
                    </div>
                </div>
                
                <div class="space-y-3">
                    <div class="flex items-center justify-between ml-1">
                        <label for="password" class="text-xs font-black text-slate-900 uppercase tracking-widest">Sua Senha</label>
                        <a href="#" class="text-[10px] font-black text-primary-600 uppercase tracking-widest hover:text-primary-700">Esqueci a senha</a>
                    </div>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-5 flex items-center pointer-events-none text-slate-400 group-focus-within:text-primary-600 transition-colors">
                            <i class="fa-solid fa-lock"></i>
                        </div>
                        <input type="password" name="password" id="password" placeholder="••••••••" class="w-full bg-slate-50 border-2 border-slate-50 text-slate-900 rounded-[1.5rem] pl-12 pr-6 py-4 outline-none focus:border-primary-600 focus:bg-white transition-all font-medium" required>
                    </div>
                </div>

                <div class="flex items-center">
                    <label class="flex items-center group cursor-pointer">
                        <input type="checkbox" class="w-6 h-6 text-primary-600 bg-slate-50 border-slate-200 rounded-xl focus:ring-primary-500 transition-all">
                        <span class="ml-3 text-sm font-bold text-slate-500 group-hover:text-slate-900 transition-colors">Lembrar de mim</span>
                    </label>
                </div>

                <button type="submit" class="w-full bg-slate-900 text-white rounded-[1.5rem] py-5 font-black text-sm uppercase tracking-widest shadow-2xl shadow-slate-900/30 hover:bg-primary-600 hover:-translate-y-1.5 transition-all active:translate-y-0">
                    Entrar na Plataforma
                    <i class="fa-solid fa-arrow-right-to-bracket ml-2"></i>
                </button>
                
                <div class="relative py-4">
                    <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-slate-100"></div></div>
                    <div class="relative flex justify-center text-[10px] uppercase font-black"><span class="bg-white px-4 text-slate-300 tracking-widest">Ou continue com</span></div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <button type="button" class="flex items-center justify-center gap-3 px-6 py-4 bg-white border-2 border-slate-50 rounded-2xl hover:bg-slate-50 transition-all">
                        <i class="fa-brands fa-google text-slate-900"></i>
                        <span class="text-xs font-black text-slate-900 uppercase">Google</span>
                    </button>
                    <button type="button" class="flex items-center justify-center gap-3 px-6 py-4 bg-white border-2 border-slate-50 rounded-2xl hover:bg-slate-50 transition-all">
                        <i class="fa-brands fa-apple text-slate-900"></i>
                        <span class="text-xs font-black text-slate-900 uppercase">Apple</span>
                    </button>
                </div>

                <p class="text-xs font-bold text-slate-400 text-center mt-8">
                    Novo por aqui? <a href="/auth/register" class="text-primary-600 hover:text-primary-700 border-b-2 border-primary-600/20 pb-0.5">Crie sua conta agora</a>
                </p>
            </form>
        </div>
    </div>
</section>
</div>
</section>
