<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Workaholic | Conectando Talentos e Oportunidades</title>
    
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Tailwind Play CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            300: '#93c5fd',
                            400: '#60a5fa',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                            950: '#172554',
                        },
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    borderRadius: {
                        '4xl': '2rem',
                    }
                }
            }
        }
    </script>
    
    <link rel="stylesheet" href="/css/style.css">
</head>
<body class="bg-[#f8fafc] text-slate-900 font-sans antialiased selection:bg-primary-500 selection:text-white">

<!-- Navbar -->
<nav class="fixed top-0 w-full z-50 px-4 md:px-8 py-4">
    <div class="max-w-7xl mx-auto">
        <div class="bg-white/80 backdrop-blur-xl border border-white/20 shadow-2xl shadow-primary-500/5 rounded-3xl md:rounded-[2rem] px-6 py-3 flex items-center justify-between transition-all duration-300">
            <a href="/" class="flex items-center gap-3 group">
                <div class="w-10 h-10 bg-primary-600 rounded-2xl flex items-center justify-center text-white shadow-xl shadow-primary-500/40 transition-transform group-hover:scale-110">
                    <i class="fa-solid fa-bolt-lightning text-xl"></i>
                </div>
                <span class="text-2xl font-black tracking-tighter text-slate-900">Workaholic</span>
            </a>
            
            <div class="hidden md:flex items-center gap-8">
                <a href="/services" class="text-sm font-semibold text-slate-500 hover:text-primary-600 transition-colors">Serviços</a>
                <a href="/professionals" class="text-sm font-semibold text-slate-500 hover:text-primary-600 transition-colors">Talentos</a>
            </div>

            <div class="flex items-center gap-3">
                <?php if ($this->session->has_userdata('user_id')): ?>
                    <a href="/dashboard" class="hidden md:block text-sm font-bold text-slate-900 px-4 py-2 hover:bg-slate-50 rounded-2xl transition-all">Meu Painel</a>
                    <a href="/auth/logout" class="bg-primary-600 text-white text-sm font-bold px-6 py-2.5 rounded-2xl shadow-lg shadow-primary-500/30 hover:bg-primary-700 hover:-translate-y-0.5 transition-all active:translate-y-0">Sair</a>
                <?php else: ?>
                    <a href="/auth/login" class="text-sm font-bold text-slate-500 px-4 py-2 hover:text-primary-600 transition-all">Entrar</a>
                    <a href="/auth/register" class="bg-primary-600 text-white text-sm font-bold px-6 py-2.5 rounded-2xl shadow-lg shadow-primary-500/30 hover:bg-primary-700 hover:-translate-y-0.5 transition-all active:translate-y-0">Começar</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<main class="pt-[90px] min-h-screen">
