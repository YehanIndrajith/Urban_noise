<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'URBNOISE-X') — Urban Noise Analysis</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;600&family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Outfit', sans-serif; background-color: #020617; }
        .font-mono { font-family: 'JetBrains Mono', monospace; }
        
        .card { 
            background: rgba(15, 23, 42, 0.5);
            backdrop-filter: blur(16px); 
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.05);
            box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.2);
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1), box-shadow 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        .text-gradient {
            background-clip: text;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .bg-mesh {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            z-index: -1;
            background: 
                radial-gradient(circle at 15% 15%, rgba(139, 92, 246, 0.12) 0%, transparent 45%),
                radial-gradient(circle at 85% 85%, rgba(217, 70, 239, 0.12) 0%, transparent 45%);
            pointer-events: none;
        }
        
        /* Custom scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #0f172a; }
        ::-webkit-scrollbar-thumb { background: #334155; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #475569; }
    </style>
</head>
<body class="bg-slate-950 text-slate-200 min-h-screen relative overflow-x-hidden selection:bg-violet-500/30">
    <div class="bg-mesh"></div>
    
    <nav class="pt-6 pb-2 px-4 sticky top-0 z-50">
        <div class="max-w-4xl mx-auto rounded-full border border-white/5 bg-slate-900/60 backdrop-blur-xl shadow-[0_4px_30px_rgba(0,0,0,0.3)] px-6 py-3 flex items-center justify-between transition-all">
            <a href="{{ route('analyze.home') }}" class="text-xl font-bold tracking-tight text-gradient bg-gradient-to-r from-violet-400 to-fuchsia-400 hover:from-violet-300 hover:to-fuchsia-300 transition-all">URBNOISE-X</a>
            
            <div class="flex gap-6 items-center">
                <a href="{{ route('analyze.home') }}" class="text-sm font-medium transition-all hover:-translate-y-0.5 {{ request()->routeIs('analyze*') ? 'text-white drop-shadow-[0_0_8px_rgba(255,255,255,0.3)]' : 'text-slate-400 hover:text-white' }}">Analyze</a>
                <a href="{{ route('compare') }}" class="text-sm font-medium transition-all hover:-translate-y-0.5 {{ request()->routeIs('compare*') ? 'text-white drop-shadow-[0_0_8px_rgba(255,255,255,0.3)]' : 'text-slate-400 hover:text-white' }}">Compare Clips</a>
            </div>
        </div>
    </nav>
    
    <main class="max-w-5xl mx-auto px-4 py-10 relative z-10">
        @if (session('error'))
            <div class="mb-8 p-4 rounded-xl bg-amber-950/40 border border-amber-500/30 text-amber-200 backdrop-blur-sm shadow-lg flex items-center gap-3">
                <svg class="w-5 h-5 text-amber-500 flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                {!! session('error') !!}
            </div>
        @endif
        @if ($errors->any())
            <div class="mb-8 p-5 rounded-xl bg-red-950/40 border border-red-500/30 text-red-200 backdrop-blur-sm shadow-lg">
                <ul class="list-disc list-inside space-y-1 text-sm">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        
        <div class="animate-[fadeIn_0.5s_ease-out]">
            @yield('content')
        </div>
    </main>
    
    <style>
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</body>
</html>
