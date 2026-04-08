@extends('layouts.app')

@section('title', 'Analyze')

@section('content')
<div class="space-y-10">
    <div class="text-center mb-12">
        <h1 class="text-4xl md:text-5xl font-bold text-white tracking-tight mb-4 hidden md:block">
            Urban Noise Analysis
        </h1>
        <p class="text-slate-400 text-lg md:text-xl font-light">
            Upload an environmental recording and let the <span class="text-fuchsia-400 font-medium">URBNOISE-X</span> model break it down.
        </p>
    </div>

    {{-- Section 1: Audio Input --}}
    <section class="card rounded-2xl p-6 md:p-8 relative overflow-hidden group">
        <div class="absolute top-0 left-0 w-full h-1 bg-gradient-to-r from-violet-500 via-fuchsia-500 to-violet-500 opacity-50 group-hover:opacity-100 transition-opacity"></div>
        
        <h2 class="text-xl font-semibold text-white mb-6 flex items-center gap-2">
            <svg class="w-5 h-5 text-violet-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19V6l12-3v13M9 19c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zm12-3c0 1.105-1.343 2-3 2s-3-.895-3-2 1.343-2 3-2 3 .895 3 2zM9 10l12-3"/></svg>
            Dataset Input
        </h2>
        
        <form action="{{ route('analyze.process') }}" method="POST" enctype="multipart/form-data" id="analyze-form">
            @csrf
            
            <div class="relative border-2 border-dashed border-slate-700/70 hover:border-violet-500/50 rounded-xl p-8 transition-colors bg-slate-900/30 text-center">
                <input type="file" name="audio" accept=".wav,.mp3,audio/wav,audio/mpeg" required
                       class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" id="file-upload">
                       
                <div class="pointer-events-none">
                    <div class="w-16 h-16 rounded-full bg-slate-800 flex items-center justify-center mx-auto mb-4 border border-slate-700">
                        <svg class="w-8 h-8 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                    </div>
                    <p class="text-slate-300 font-medium mb-1"><span class="text-violet-400">Click to browse</span> or drag & drop</p>
                    <p class="text-xs text-slate-500">.WAV or .MP3 files only (≤ 4 seconds recommended)</p>
                    
                    <div id="file-name" class="mt-4 text-sm font-mono text-fuchsia-300 hidden"></div>
                </div>
            </div>
            
            <div class="mt-6 flex justify-end">
                <button type="submit" class="px-8 py-3 rounded-full bg-slate-800 border border-slate-700 hover:border-fuchsia-500 text-white font-medium transition-all shadow-lg hover:shadow-fuchsia-500/20 group relative overflow-hidden">
                    <span class="relative z-10">Run Analysis</span>
                    <div class="absolute inset-0 bg-gradient-to-r from-violet-600 to-fuchsia-600 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                </button>
            </div>
        </form>

        @if(isset($result))
            <div class="mt-8 pt-8 border-t border-slate-800">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <p class="text-sm text-slate-400 mb-2">Input Audio Preview</p>
                        <audio controls class="w-full max-w-sm rounded-full custom-audio" src="{{ $result['audio_url'] ?? asset('storage/'.$audioPath) }}"></audio>
                    </div>
                    <div class="flex gap-4">
                        <div class="px-4 py-2 rounded-lg bg-slate-800/50 border border-slate-700">
                            <span class="text-xs text-slate-500 block">Duration</span>
                            <span class="font-mono text-slate-300">{{ $result['duration_seconds'] ?? '—' }}s</span>
                        </div>
                        <div class="px-4 py-2 rounded-lg bg-slate-800/50 border border-slate-700">
                            <span class="text-xs text-slate-500 block">Sample Rate</span>
                            <span class="font-mono text-slate-300">{{ $result['sample_rate'] ?? '—' }} Hz</span>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </section>

    @if(isset($result))
        {{-- Section 2: Prediction Results --}}
        <section class="card rounded-2xl p-6 md:p-8">
            <h2 class="text-xl font-semibold text-white mb-6 flex items-center gap-2">
                <svg class="w-5 h-5 text-violet-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                Model Inference
            </h2>
            
            <div class="grid md:grid-cols-12 gap-8 items-center">
                <div class="md:col-span-5 flex flex-col justify-center items-center p-8 rounded-2xl bg-gradient-to-br from-slate-800 to-slate-900 border border-slate-700 relative overflow-hidden">
                    <div class="absolute -top-10 -right-10 w-32 h-32 bg-violet-500/20 rounded-full blur-2xl"></div>
                    <div class="absolute -bottom-10 -left-10 w-32 h-32 bg-fuchsia-500/20 rounded-full blur-2xl"></div>
                    
                    <p class="text-slate-400 text-sm uppercase tracking-widest mb-2 z-10">Predicted Level</p>
                    <p class="text-5xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-white to-slate-400 z-10 drop-shadow-sm mb-4">{{ $result['predicted_class'] }}</p>
                    
                    <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-slate-950/50 border border-white/5 z-10">
                        <span class="text-slate-400 text-sm">Confidence</span>
                        <span class="text-violet-400 font-mono font-medium">{{ number_format(($result['confidence'] ?? 0) * 100, 1) }}%</span>
                    </div>
                </div>
                
                <div class="md:col-span-7">
                    <p class="text-slate-400 text-sm mb-4">Probability Distribution</p>
                    <div class="space-y-4">
                        @foreach($result['probabilities'] ?? [] as $class => $prob)
                            <div>
                                <div class="flex justify-between mb-1 text-sm font-medium">
                                    <span class="text-slate-300">{{ $class }}</span>
                                    <span class="text-slate-400 font-mono">{{ number_format($prob * 100, 1) }}%</span>
                                </div>
                                <div class="w-full bg-slate-800 rounded-full h-2.5 border border-slate-700/50 overflow-hidden">
                                    <div class="h-2.5 rounded-full bg-gradient-to-r from-violet-500 to-fuchsia-500 shadow-[0_0_10px_rgba(217,70,239,0.5)]" style="width: {{ $prob * 100 }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <p class="mt-6 text-xs text-slate-500 opacity-80 border-l-2 border-amber-500/50 pl-3">
                        Machine learning classification is based on relative environmental characteristics, not calibrated multi-channel dB sensing.
                    </p>
                </div>
            </div>
        </section>

        {{-- Section 3: Explanation (Explainable AI) --}}
        <section class="card rounded-2xl p-6 md:p-8">
            <h2 class="text-xl font-semibold text-white mb-6 flex items-center gap-2">
                <svg class="w-5 h-5 text-violet-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z"/></svg>
                SHAP Explainability
            </h2>
            
            <div class="grid lg:grid-cols-2 gap-10">
                <div class="bg-slate-900/50 rounded-xl border border-slate-800 p-6">
                    <h3 class="text-slate-300 text-sm font-medium mb-4 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-violet-500"></span> Group Contributions
                    </h3>
                    <div class="h-64 relative">
                        <canvas id="groupChart"></canvas>
                    </div>
                    <div class="mt-4 p-3 bg-fuchsia-500/10 border border-fuchsia-500/20 rounded-lg text-sm text-fuchsia-200">
                        <strong>{{ $result['dominant_group'] ?? 'Acoustic' }} features</strong> drove the core classification logic for this sample.
                    </div>
                </div>
                
                <div class="bg-slate-900/50 rounded-xl border border-slate-800 p-6">
                    <h3 class="text-slate-300 text-sm font-medium mb-4 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-fuchsia-500"></span> Top 5 Drivers
                    </h3>
                    
                    <div class="overflow-hidden border border-slate-700/50 rounded-lg">
                        <table class="w-full text-sm text-left">
                            <thead class="text-xs uppercase bg-slate-800 text-slate-400 border-b border-slate-700">
                                <tr>
                                    <th class="px-4 py-3 w-16">Rank</th>
                                    <th class="px-4 py-3">Feature Indicator</th>
                                    <th class="px-4 py-3 text-right">Impact</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-800">
                                @foreach(($result['top_5_features'] ?? []) as $i => $f)
                                    <tr class="bg-slate-900/30 hover:bg-slate-800/50 transition-colors">
                                        <td class="px-4 py-3 font-mono text-slate-500">0{{ $i + 1 }}</td>
                                        <td class="px-4 py-3 font-mono text-slate-300">{{ $f['name'] ?? '' }}</td>
                                        <td class="px-4 py-3 text-right">
                                            @if(($f['effect'] ?? '') === 'increase')
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-amber-500/10 border border-amber-500/20 text-amber-400 text-xs">
                                                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
                                                    Elevates
                                                </span>
                                            @else
                                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-emerald-500/10 border border-emerald-500/20 text-emerald-400 text-xs">
                                                    <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"/></svg>
                                                    Reduces
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>

        {{-- Section 4: Visuals --}}
        <section class="card rounded-2xl p-6 md:p-8">
            <h2 class="text-xl font-semibold text-white mb-6 flex items-center gap-2">
                <svg class="w-5 h-5 text-violet-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                Signal Visualizations
            </h2>
            <div class="grid lg:grid-cols-2 gap-8">
                <div class="bg-slate-900 rounded-xl p-4 border border-slate-800">
                    <p class="text-slate-400 text-sm mb-3">Time-domain Waveform</p>
                    <img src="{{ asset('storage/'.($result['waveform_path'] ?? '')) }}" alt="Waveform" class="w-full rounded-lg mix-blend-screen opacity-90">
                </div>
                <div class="bg-slate-900 rounded-xl p-4 border border-slate-800">
                    <p class="text-slate-400 text-sm mb-3">Frequency-domain Mel-Spectrogram</p>
                    <img src="{{ asset('storage/'.($result['mel_path'] ?? '')) }}" alt="Mel-spectrogram" class="w-full rounded-lg mix-blend-screen opacity-90">
                </div>
            </div>
        </section>

        {{-- Section 5: Export --}}
        <div class="flex justify-end gap-3 pb-8">
            <form action="{{ route('export.report') }}" method="POST" class="flex flex-wrap gap-3 items-center">
                @csrf
                <input type="hidden" name="predicted_level" value="{{ $result['predicted_class'] ?? '' }}">
                <input type="hidden" name="confidence" value="{{ $result['confidence'] ?? 0 }}">
                <input type="hidden" name="probabilities" value="{{ json_encode($result['probabilities'] ?? []) }}">
                <input type="hidden" name="group_contributions" value="{{ json_encode($result['group_contributions'] ?? []) }}">
                <input type="hidden" name="top_features" value="{{ json_encode($result['top_5_features'] ?? []) }}">
                
                <button type="submit" name="format" value="json" class="px-5 py-2.5 rounded-full bg-slate-800 border border-slate-700 hover:border-slate-500 text-slate-300 text-sm font-medium transition-all group flex items-center gap-2">
                    <svg class="w-4 h-4 text-slate-400 group-hover:text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>
                    Raw JSON
                </button>
                <button type="submit" name="format" value="pdf" class="px-5 py-2.5 rounded-full bg-gradient-to-r from-slate-700 to-slate-800 border border-slate-600 hover:border-violet-500 text-white text-sm font-medium transition-all shadow-lg flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Download PDF Report
                </button>
            </form>
        </div>
    @endif
</div>

<style>
/* Custom styling for HTML5 Audio player to look a bit darker on Webkit */
audio::-webkit-media-controls-panel {
  background-color: #1e293b;
}
audio::-webkit-media-controls-play-button,
audio::-webkit-media-controls-mute-button,
audio::-webkit-media-controls-timeline,
audio::-webkit-media-controls-current-time-display,
audio::-webkit-media-controls-time-remaining-display {
  filter: invert(1);
}
</style>

<script>
    // File upload display logic
    document.getElementById('file-upload')?.addEventListener('change', function(e) {
        const nameDisplay = document.getElementById('file-name');
        if (this.files && this.files.length > 0) {
            nameDisplay.textContent = this.files[0].name;
            nameDisplay.classList.remove('hidden');
        } else {
            nameDisplay.classList.add('hidden');
        }
    });

@if(isset($result) && !empty($result['group_contributions']))
(function() {
    const groups = @json($result['group_contributions'] ?? []);
    const ctx = document.getElementById('groupChart').getContext('2d');
    
    // Add grid gradients context
    let gradientPurple = ctx.createLinearGradient(0, 0, 400, 0);
    gradientPurple.addColorStop(0, 'rgba(139, 92, 246, 0.8)');
    gradientPurple.addColorStop(1, 'rgba(217, 70, 239, 0.8)');
    
    // Fallback colors for other items if multiple
    const colors = [
        gradientPurple,
        'rgba(99, 102, 241, 0.8)', // Indigo
        'rgba(236, 72, 153, 0.8)'  // Pink
    ];
    
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: Object.keys(groups),
            datasets: [{
                label: 'Relative SHAP Importance',
                data: Object.values(groups),
                backgroundColor: Object.keys(groups).map((k, i) => colors[i % colors.length]),
                borderRadius: 4,
                borderSkipped: false,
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
                    borderColor: 'rgba(139, 92, 246, 0.3)',
                    borderWidth: 1,
                    padding: 12,
                    displayColors: false,
                    callbacks: {
                        label: function(context) {
                            return 'Impact %: ' + (context.raw * 100).toFixed(1) + '%';
                        }
                    }
                }
            }
        }
    });
})();
@endif
</script>
@endsection
