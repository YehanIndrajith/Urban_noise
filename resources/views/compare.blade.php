@extends('layouts.app')

@section('title', 'Compare Clips')

@section('content')
<div class="space-y-10">
    <div class="text-center mb-12">
        <h1 class="text-4xl md:text-5xl font-bold text-white tracking-tight mb-4 hidden md:block">
            Compare Audio Models
        </h1>
        <p class="text-slate-400 text-lg font-light max-w-2xl mx-auto">
            Upload two distinct recordings to side-by-side evaluate how the ML model interprets the <span class="text-violet-400 font-medium">Acoustic, Activity,</span> and <span class="text-fuchsia-400 font-medium">Contextual</span> profiles differentially.
        </p>
    </div>

    <section class="card rounded-2xl p-6 md:p-8 relative overflow-hidden group">
        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-violet-500 via-fuchsia-500 to-violet-500 opacity-50 group-hover:opacity-100 transition-opacity"></div>
        
        <h2 class="text-xl font-semibold text-white mb-6 flex items-center gap-2">
            <svg class="w-5 h-5 text-violet-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
            Dual Upload Queue
        </h2>
        
        <form action="{{ route('compare.process') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="grid md:grid-cols-2 gap-8">
                {{-- Clip 1 --}}
                <div class="relative border-2 border-dashed border-slate-700/70 hover:border-violet-500/50 rounded-xl p-6 transition-colors bg-slate-900/30 text-center">
                    <input type="file" name="audio1" accept=".wav,.mp3,audio/wav,audio/mpeg" required
                           class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" id="file1-upload">
                    <div class="pointer-events-none">
                        <div class="w-12 h-12 rounded-full bg-slate-800 flex items-center justify-center mx-auto mb-3 border border-slate-700">
                            <span class="font-mono text-violet-400 font-bold">1</span>
                        </div>
                        <p class="text-slate-300 font-medium text-sm mb-1">Select First Sample</p>
                        <p class="text-xs text-slate-500">.WAV or .MP3</p>
                        <div id="file1-name" class="mt-3 text-xs font-mono text-fuchsia-300 hidden"></div>
                    </div>
                </div>

                {{-- Clip 2 --}}
                <div class="relative border-2 border-dashed border-slate-700/70 hover:border-violet-500/50 rounded-xl p-6 transition-colors bg-slate-900/30 text-center">
                    <input type="file" name="audio2" accept=".wav,.mp3,audio/wav,audio/mpeg" required
                           class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" id="file2-upload">
                    <div class="pointer-events-none">
                        <div class="w-12 h-12 rounded-full bg-slate-800 flex items-center justify-center mx-auto mb-3 border border-slate-700">
                            <span class="font-mono text-fuchsia-400 font-bold">2</span>
                        </div>
                        <p class="text-slate-300 font-medium text-sm mb-1">Select Second Sample</p>
                        <p class="text-xs text-slate-500">.WAV or .MP3</p>
                        <div id="file2-name" class="mt-3 text-xs font-mono text-fuchsia-300 hidden"></div>
                    </div>
                </div>
            </div>
            
            <div class="mt-8 flex justify-end">
                <button type="submit" class="px-8 py-3 rounded-full bg-slate-800 border border-slate-700 hover:border-violet-500 text-white font-medium transition-all shadow-lg hover:shadow-violet-500/20 group relative overflow-hidden">
                    <span class="relative z-10">Run Comparison</span>
                    <div class="absolute inset-0 bg-gradient-to-r from-fuchsia-600 to-violet-600 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                </button>
            </div>
        </form>
    </section>

    @if(isset($result1) && isset($result2))
        <section class="card rounded-2xl p-6 md:p-8">
            <h2 class="text-xl font-semibold text-white mb-6 flex items-center gap-2">
                <svg class="w-5 h-5 text-violet-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                Model Divergence
            </h2>
            
            <div class="grid md:grid-cols-2 gap-8 content-stretch">
                {{-- Result 1 --}}
                <div class="bg-slate-900/50 rounded-xl border border-slate-800 p-6 flex flex-col">
                    <div class="flex justify-between items-start mb-6 pb-4 border-b border-slate-700/50">
                        <div>
                            <h3 class="font-medium text-slate-200 truncate pr-4 max-w-[200px]" title="{{ $name1 ?? 'Clip 1' }}">{{ $name1 ?? 'Clip 1' }}</h3>
                            <p class="text-xs text-slate-500 mt-1">First Sample</p>
                        </div>
                        <div class="text-right">
                            <span class="text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-violet-400 to-violet-200">{{ $result1['predicted_class'] ?? '—' }}</span>
                            <p class="text-xs text-slate-400 mt-1 font-mono pl-2">Confidence: {{ number_format(($result1['confidence'] ?? 0) * 100, 1) }}%</p>
                        </div>
                    </div>
                    
                    <div class="flex-1 min-h-[240px] relative">
                        <canvas id="compareChart1"></canvas>
                    </div>
                </div>
                
                {{-- Result 2 --}}
                <div class="bg-slate-900/50 rounded-xl border border-slate-800 p-6 flex flex-col">
                    <div class="flex justify-between items-start mb-6 pb-4 border-b border-slate-700/50">
                        <div>
                            <h3 class="font-medium text-slate-200 truncate pr-4 max-w-[200px]" title="{{ $name2 ?? 'Clip 2' }}">{{ $name2 ?? 'Clip 2' }}</h3>
                            <p class="text-xs text-slate-500 mt-1">Second Sample</p>
                        </div>
                        <div class="text-right">
                            <span class="text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-fuchsia-400 to-fuchsia-200">{{ $result2['predicted_class'] ?? '—' }}</span>
                            <p class="text-xs text-slate-400 mt-1 font-mono pl-2">Confidence: {{ number_format(($result2['confidence'] ?? 0) * 100, 1) }}%</p>
                        </div>
                    </div>
                    
                    <div class="flex-1 min-h-[240px] relative">
                        <canvas id="compareChart2"></canvas>
                    </div>
                </div>
            </div>
            
            <div class="mt-6 flex justify-end">
                 <button onclick="window.history.back()" class="px-5 py-2 text-sm text-slate-400 hover:text-white transition-colors flex items-center gap-2">
                     <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                     Try Another Comparison
                 </button>
            </div>
        </section>
    @endif
</div>

<script>
    // File inputs text updates
    document.getElementById('file1-upload')?.addEventListener('change', function() {
        const span = document.getElementById('file1-name');
        if (this.files.length) { span.textContent = this.files[0].name; span.classList.remove('hidden'); }
        else span.classList.add('hidden');
    });
    
    document.getElementById('file2-upload')?.addEventListener('change', function() {
        const span = document.getElementById('file2-name');
        if (this.files.length) { span.textContent = this.files[0].name; span.classList.remove('hidden'); }
        else span.classList.add('hidden');
    });

@if(isset($result1) && isset($result2) && !empty($result1['group_contributions']) && !empty($result2['group_contributions']))
(function() {
    function makeChart(canvasId, data, isPinkOverride) {
        const ctx = document.getElementById(canvasId).getContext('2d');
        
        // Define exact color palette logic based on the visual
        let mainGrad = ctx.createLinearGradient(0, 0, 300, 0);
        if (isPinkOverride) {
            mainGrad.addColorStop(0, 'rgba(217, 70, 239, 0.8)'); // Fuchsia
            mainGrad.addColorStop(1, 'rgba(236, 72, 153, 0.8)'); // Pink
        } else {
            mainGrad.addColorStop(0, 'rgba(139, 92, 246, 0.8)'); // Violet
            mainGrad.addColorStop(1, 'rgba(192, 132, 252, 0.8)'); // Light Violet
        }
        
        const fallbacks = [mainGrad, 'rgba(56, 189, 248, 0.8)', 'rgba(52, 211, 153, 0.8)'];

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: Object.keys(data),
                datasets: [{
                    label: 'Relative SHAP Importance',
                    data: Object.values(data),
                    backgroundColor: Object.keys(data).map((k, i) => fallbacks[i % fallbacks.length]),
                    borderRadius: 4,
                }]
            },
            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: { 
                        max: 1, 
                        grid: { color: 'rgba(51, 65, 85, 0.5)', drawBorder: false }, 
                        ticks: { color: '#64748b', font: { family: "'JetBrains Mono', monospace" } } 
                    },
                    y: { 
                        grid: { display: false, drawBorder: false }, 
                        ticks: { color: '#cbd5e1', font: { family: "'Outfit', sans-serif" } } 
                    }
                },
                plugins: { 
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: 'rgba(15, 23, 42, 0.9)',
                        titleColor: '#e2e8f0',
                        bodyColor: '#e2e8f0',
                        borderColor: isPinkOverride ? 'rgba(217, 70, 239, 0.3)' : 'rgba(139, 92, 246, 0.3)',
                        borderWidth: 1,
                        padding: 12,
                        displayColors: false,
                        callbacks: {
                            label: function(context) {
                                return 'Impact: ' + (context.raw * 100).toFixed(1) + '%';
                            }
                        }
                    }
                }
            }
        });
    }
    
    makeChart('compareChart1', @json($result1['group_contributions']), false);
    makeChart('compareChart2', @json($result2['group_contributions']), true);
})();
@endif
</script>
@endsection
