<section class="max-w-3xl mx-auto p-4 pt-12">
    <div class="mb-10 text-center">
        <h1 class="text-4xl font-extrabold text-slate-900 tracking-tight mb-2">Publicar Novo Serviço</h1>
        <p class="text-slate-500 text-lg">Defina seu serviço e comece a receber pedidos de clientes.</p>
    </div>

    <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-2xl shadow-slate-200/50 p-8 md:p-12">
        <form action="/services/create" method="POST" class="space-y-8">
            <div class="grid grid-cols-1 gap-8">
                <!-- Título -->
                <div>
                    <label class="block mb-2 text-sm font-bold text-slate-900 uppercase tracking-wider">O que você vai oferecer?</label>
                    <input type="text" name="title" placeholder="Ex: Vou criar um logotipo profissional para sua marca" class="bg-slate-50 border border-slate-200 text-slate-900 text-lg rounded-2xl focus:ring-primary-500 focus:border-primary-500 block w-full p-4 outline-none transition-all placeholder:text-slate-300" required>
                    <p class="text-xs text-slate-400 mt-2">Dica: Use um título direto que descreva o resultado final.</p>
                </div>

                <!-- Categoria -->
                <div>
                    <label class="block mb-2 text-sm font-bold text-slate-900 uppercase tracking-wider">Categoria</label>
                    <select name="category_id" class="bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-2xl focus:ring-primary-500 focus:border-primary-500 block w-full p-4 outline-none appearance-none cursor-pointer" required>
                        <option value="" disabled selected>Escolha uma categoria...</option>
                        <?php foreach($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>"><?= htmlspecialchars($cat['name']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <!-- Descrição -->
                <div>
                    <label class="block mb-2 text-sm font-bold text-slate-900 uppercase tracking-wider">Descrição Detalhada</label>
                    <textarea name="description" rows="8" class="bg-slate-50 border border-slate-200 text-slate-900 text-sm rounded-2xl focus:ring-primary-500 focus:border-primary-500 block w-full p-4 outline-none transition-all placeholder:text-slate-300" placeholder="Explique como você trabalha, o que está incluso no serviço e o que o cliente precisa enviar para começar..." required></textarea>
                </div>

                <!-- Preço e Prazo -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block mb-2 text-sm font-bold text-slate-900 uppercase tracking-wider">Preço Inicial (R$)</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 flex items-center pl-4 pointer-events-none text-slate-400 font-bold">R$</div>
                            <input type="number" name="price" step="0.01" placeholder="0,00" class="bg-slate-50 border border-slate-200 text-slate-900 text-lg rounded-2xl focus:ring-primary-500 focus:border-primary-500 block w-full pl-12 p-4 outline-none transition-all" required>
                        </div>
                    </div>
                    <div>
                        <label class="block mb-2 text-sm font-bold text-slate-900 uppercase tracking-wider">Prazo de Entrega (Dias)</label>
                        <input type="number" name="delivery_time_days" placeholder="Ex: 5" class="bg-slate-50 border border-slate-200 text-slate-900 text-lg rounded-2xl focus:ring-primary-500 focus:border-primary-500 block w-full p-4 outline-none transition-all" required>
                    </div>
                </div>
            </div>

            <div class="pt-8 border-t border-slate-50 flex items-center justify-between gap-4">
                <a href="/services" class="text-sm font-bold text-slate-500 hover:text-slate-700 transition-colors uppercase tracking-widest">Cancelar</a>
                <button type="submit" class="px-10 py-4 bg-primary-600 text-white rounded-2xl font-bold hover:bg-primary-700 transition-all shadow-xl shadow-primary-500/40 transform hover:-translate-y-1 active:translate-y-0">Publicar Agora</button>
            </div>
        </form>
    </div>
</section>
