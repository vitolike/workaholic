<section class="max-w-screen-xl mx-auto p-4 pt-10">
    <div class="mb-10 flex justify-between items-end">
        <div>
            <h1 class="text-3xl font-black text-slate-900 tracking-tight">Moderação de Serviços</h1>
            <p class="text-slate-500 mt-1">Gerencie os serviços publicados no marketplace.</p>
        </div>
    </div>

    <div class="bg-white rounded-[2.5rem] border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-slate-50/50 text-[10px] font-black text-slate-400 uppercase tracking-widest">
                    <tr>
                        <th class="px-8 py-4">Serviço</th>
                        <th class="px-4 py-4">Profissional</th>
                        <th class="px-4 py-4">Preço</th>
                        <th class="px-4 py-4">Status</th>
                        <th class="px-8 py-4">Ação</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-50">
                    <?php foreach ($services as $s): ?>
                        <tr class="hover:bg-slate-50/50 transition-colors">
                            <td class="px-8 py-4">
                                <div class="font-bold text-slate-900"><?= htmlspecialchars($s['title']) ?></div>
                                <div class="text-[10px] text-slate-400 uppercase font-black"><?= htmlspecialchars($s['slug']) ?></div>
                            </td>
                            <td class="px-4 py-4 text-slate-600 font-medium"><?= htmlspecialchars($s['first_name'] . ' ' . $s['last_name']) ?></td>
                            <td class="px-4 py-4 font-bold text-primary-600">R$ <?= number_format($s['price'], 2, ',', '.') ?></td>
                            <td class="px-4 py-4">
                                <span class="px-2 py-0.5 bg-green-50 text-green-600 rounded-md border border-green-100 font-bold text-[9px] uppercase"><?= htmlspecialchars($s['moderation_status']) ?></span>
                            </td>
                            <td class="px-8 py-4 flex gap-4">
                                <a href="/services/details/<?= $s['slug'] ?>" class="text-[10px] font-black text-primary-600 hover:text-primary-700">VER</a>
                                <a href="/admin/delete_service/<?= $s['id'] ?>" onclick="return confirm('Tem certeza?')" class="text-[10px] font-black text-red-500 hover:text-red-700">EXCLUIR</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>
