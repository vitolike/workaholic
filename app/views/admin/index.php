<section class="max-w-screen-xl mx-auto p-4 pt-10">
    <div class="mb-10 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
        <div>
            <h1 class="text-3xl font-black text-slate-900 tracking-tight">Painel de Controle Admin</h1>
            <p class="text-slate-500 mt-1">Visão geral do sistema e monitoramento de segurança.</p>
        </div>
        <div class="flex gap-2">
            <a href="/admin/users" class="px-4 py-2 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-50 transition-all">Gerenciar Usuários</a>
            <a href="/admin/violations" class="px-4 py-2 bg-red-600 text-white rounded-xl text-xs font-bold hover:bg-red-700 transition-all shadow-lg shadow-red-500/20">Ver Violações</a>
        </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-10">
        <?php foreach ($stats as $label => $value): ?>
            <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm">
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1"><?= str_replace('_', ' ', $label) ?></p>
                <h3 class="text-3xl font-black text-slate-900"><?= $value ?></h3>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Recent Violations -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
                <div class="px-8 py-6 border-b border-slate-50 flex items-center justify-between bg-slate-50/30">
                    <h3 class="font-bold text-slate-900">Tentativas de Contato Externo (Recentes)</h3>
                    <a href="/admin/violations" class="text-xs text-primary-600 font-bold hover:underline">Ver todas</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-slate-50/50 text-[10px] font-black text-slate-400 uppercase tracking-widest">
                            <tr>
                                <th class="px-8 py-4">Usuário</th>
                                <th class="px-4 py-4">Padrão Detectado</th>
                                <th class="px-4 py-4">Data</th>
                                <th class="px-8 py-4">Conteúdo</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            <?php foreach ($violations as $v): ?>
                                <tr class="hover:bg-slate-50/50 transition-colors">
                                    <td class="px-8 py-4 font-bold text-slate-900"><?= htmlspecialchars($v['username']) ?></td>
                                    <td class="px-4 py-4">
                                        <span class="px-2 py-0.5 bg-red-50 text-red-600 rounded-md border border-red-100 font-bold text-[10px] uppercase"><?= htmlspecialchars($v['detected_pattern']) ?></span>
                                    </td>
                                    <td class="px-4 py-4 text-slate-500 text-xs"><?= date('d/m H:i', strtotime($v['created_at'])) ?></td>
                                    <td class="px-8 py-4 text-slate-400 text-xs italic truncate max-w-xs"><?= htmlspecialchars($v['raw_content']) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Quick Actions / Reports -->
        <div class="space-y-6">
            <div class="bg-slate-900 rounded-[2.5rem] p-8 text-white shadow-2xl">
                <h3 class="text-lg font-bold mb-6">Ações Rápidas</h3>
                <div class="space-y-3">
                    <button class="w-full py-3 bg-white/10 hover:bg-white/20 rounded-xl text-sm font-bold transition-all text-left px-4 flex items-center justify-between">
                        Suspender Novos Cadastros
                        <div class="w-2 h-2 rounded-full bg-green-500 shadow-[0_0_8px_rgba(34,197,94,0.5)]"></div>
                    </button>
                    <button class="w-full py-3 bg-white/10 hover:bg-white/20 rounded-xl text-sm font-bold transition-all text-left px-4 flex items-center justify-between">
                        Modo de Manutenção
                        <div class="w-2 h-2 rounded-full bg-slate-500"></div>
                    </button>
                </div>
            </div>

            <div class="bg-white rounded-[2.5rem] border border-slate-100 p-8 shadow-sm">
                 <h4 class="font-bold text-slate-900 mb-4 tracking-tight">Denúncias Pendentes</h4>
                 <div class="text-center py-6">
                      <p class="text-slate-400 text-xs italic">Nenhuma denúncia aguardando revisão.</p>
                 </div>
            </div>
        </div>
    </div>
</section>
