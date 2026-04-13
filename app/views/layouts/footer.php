</main>

<footer class="bg-white rounded-lg shadow m-4 border border-slate-200 mt-20">
    <div class="w-full max-w-screen-xl mx-auto p-4 md:py-8">
        <div class="sm:flex sm:items-center sm:justify-between">
            <a href="/" class="flex items-center mb-4 sm:mb-0 space-x-3 rtl:space-x-reverse group">
                <span class="self-center text-2xl font-bold whitespace-nowrap text-primary-600 transition-transform group-hover:scale-105">Workaholic</span>
            </a>
            <ul class="flex flex-wrap items-center mb-6 text-sm font-medium text-slate-500 sm:mb-0">
                <li>
                    <a href="#" class="hover:text-primary-600 hover:underline me-4 md:me-6">Sobre nós</a>
                </li>
                <li>
                    <a href="#" class="hover:text-primary-600 hover:underline me-4 md:me-6">Termos de uso</a>
                </li>
                <li>
                    <a href="#" class="hover:text-primary-600 hover:underline me-4 md:me-6">Política de Privacidade</a>
                </li>
                <li>
                    <a href="#" class="hover:text-primary-600 hover:underline">Contato</a>
                </li>
            </ul>
        </div>
        <hr class="my-6 border-slate-200 sm:mx-auto lg:my-8" />
        <span class="block text-sm text-slate-500 sm:text-center">© 2026 <a href="/" class="hover:underline">Workaholic™</a>. Todos os direitos reservados.</span>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/flowbite@3.0.0/dist/flowbite.min.js"></script>
<script>
    // Gerenciamento de Notificações
    const bellBtn = document.getElementById('notificationBell');
    const notifDropdown = document.getElementById('notificationDropdown');
    const notifCount = document.getElementById('notif-count');
    const notifList = document.getElementById('notificationList');

    if (bellBtn) {
        // Polling para contar notificações não lidas
        const checkNotifs = async () => {
            try {
                const res = await fetch('/notifications/count');
                const data = await res.json();
                if (data.unread_count > 0) {
                    notifCount.textContent = data.unread_count;
                    notifCount.classList.remove('hidden');
                } else {
                    notifCount.classList.add('hidden');
                }
            } catch (e) {}
        };

        setInterval(checkNotifs, 30000);
        checkNotifs();

        // Toggle Dropdown
        bellBtn.addEventListener('click', async () => {
            notifDropdown.classList.toggle('hidden');
            if (!notifDropdown.classList.contains('hidden')) {
                loadNotifications();
            }
        });

        // Fechar ao clicar fora
        document.addEventListener('click', (e) => {
            if (!bellBtn.contains(e.target) && !notifDropdown.contains(e.target)) {
                notifDropdown.classList.add('hidden');
            }
        });

        async function loadNotifications() {
            try {
                const res = await fetch('/notifications');
                const data = await res.json();
                
                if (data.length > 0) {
                    notifList.innerHTML = data.map(n => `
                        <a href="${n.link}" onclick="markAsRead(${n.id})" class="block p-4 border-b border-slate-50 hover:bg-slate-50 transition-colors">
                            <p class="text-sm font-bold text-slate-900">${n.title}</p>
                            <p class="text-xs text-slate-500 mt-1">${n.body}</p>
                            <span class="text-[10px] text-slate-400 mt-2 block">${new Date(n.created_at).toLocaleString()}</span>
                        </a>
                    `).join('');
                } else {
                    notifList.innerHTML = '<div class="p-8 text-center text-slate-400 text-sm">Sem notificações novas.</div>';
                }
            } catch (e) {
                notifList.innerHTML = '<div class="p-8 text-center text-red-400 text-sm">Erro ao carregar.</div>';
            }
        }

        window.markAsRead = async (id) => {
            await fetch(`/notifications/mark_read/${id}`);
        };
    }
</script>
</body>
</html>
