<section class="max-w-screen-xl mx-auto p-4 pt-10">
    <div class="mb-10">
        <h1 class="text-3xl font-black text-slate-900 tracking-tight">Gestão de Usuários</h1>
        <p class="text-slate-500 mt-1">Lista completa de contas e níveis de acesso.</p>
    </div>

    <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50/50 text-[10px] font-black text-slate-400 uppercase tracking-widest">
                    <tr>
                        <th class="px-8 py-4">Nome</th>
                        <th class="px-4 py-4">Email</th>
                        <th class="px-4 py-4">Nível</th>
                        <th class="px-4 py-4">Tipo</th>
                        <th class="px-4 py-4">Status</th>
                        <th class="px-8 py-4">Ação</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    <?php foreach ($users as $u): ?>
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-8 py-4 font-bold text-slate-900"><?= htmlspecialchars($u['first_name'] . ' ' . $u['last_name']) ?></td>
                            <td class="px-4 py-4 text-slate-500 text-xs"><?= htmlspecialchars($u['email']) ?></td>
                            <td class="px-4 py-4">
                                <span class="px-2 py-0.5 bg-blue-50 text-blue-600 rounded-md border border-blue-100 font-bold text-[9px] uppercase"><?= htmlspecialchars($u['role_name']) ?></span>
                            </td>
                            <td class="px-4 py-4 text-slate-400 text-xs uppercase font-bold tracking-widest"><?= htmlspecialchars($u['account_type']) ?></td>
                            <td class="px-4 py-4">
                                 <?php if ($u['is_active']): ?>
                                     <div class="flex items-center gap-1 text-green-500 text-[10px] font-bold">
                                         <div class="w-1.5 h-1.5 rounded-full bg-green-500"></div>
                                         ATIVO
                                     </div>
                                 <?php else: ?>
                                     <div class="flex items-center gap-1 text-red-500 text-[10px] font-bold">
                                         <div class="w-1.5 h-1.5 rounded-full bg-red-500"></div>
                                         INATIVO
                                     </div>
                                 <?php endif; ?>
                            </td>
                            <td class="px-8 py-4 flex gap-4">
                                <button class="text-xs font-black text-primary-600 hover:text-primary-700">EDITAR</button>
                                <a href="/admin/toggle_status/<?= $u['id'] ?>" class="text-[10px] font-black <?= $u['is_active'] ? 'text-red-500 hover:text-red-700' : 'text-green-500 hover:text-green-700' ?>">
                                    <?= $u['is_active'] ? 'DESATIVAR' : 'ATIVAR' ?>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
