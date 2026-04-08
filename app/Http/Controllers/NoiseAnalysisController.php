<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Process;

class NoiseAnalysisController extends Controller
{
    private const MAX_DURATION_SECONDS = 4;
    private const ALLOWED_MIMES = ['audio/wav', 'audio/wave', 'audio/x-wav', 'audio/mpeg', 'audio/mp3'];

    public function analyze()
    {
        return view('analyze');
    }

    public function processAnalyze(Request $request)
    {
        $request->validate([
            'audio' => 'required|file|mimes:wav,mp3|max:10240',
        ]);

        $file = $request->file('audio');
        $filename = \Illuminate\Support\Str::random(40) . '.' . ($file->getClientOriginalExtension() ?: 'wav');
        $file->move(storage_path('app/public/audio_uploads'), $filename);
        $path = 'audio_uploads/' . $filename;
        $fullPath = storage_path('app/public/' . $path);

        try {
            $result = $this->runPythonAnalysis($fullPath, dirname($fullPath));
            $result['audio_url'] = asset('storage/' . $path);
            $result['audio_storage_path'] = $path;
            $result['original_name'] = $file->getClientOriginalName();
            return view('analyze', ['result' => $result, 'audioPath' => $path]);
        } catch (\Exception $e) {
            return back()->withErrors(['audio' => 'Analysis failed: ' . $e->getMessage()])->withInput();
        }
    }

    public function compare()
    {
        return view('compare');
    }

    public function processCompare(Request $request)
    {
        $request->validate([
            'audio1' => 'required|file|mimes:wav,mp3|max:10240',
            'audio2' => 'required|file|mimes:wav,mp3|max:10240',
        ]);

        $file1 = $request->file('audio1');
        $filename1 = \Illuminate\Support\Str::random(40) . '.' . ($file1->getClientOriginalExtension() ?: 'wav');
        $file1->move(storage_path('app/public/audio_uploads'), $filename1);
        $path1 = 'audio_uploads/' . $filename1;

        $file2 = $request->file('audio2');
        $filename2 = \Illuminate\Support\Str::random(40) . '.' . ($file2->getClientOriginalExtension() ?: 'wav');
        $file2->move(storage_path('app/public/audio_uploads'), $filename2);
        $path2 = 'audio_uploads/' . $filename2;
        $fullPath1 = storage_path('app/public/' . $path1);
        $fullPath2 = storage_path('app/public/' . $path2);
        $outDir1 = dirname($fullPath1);
        $outDir2 = dirname($fullPath2);

        try {
            $result1 = $this->runPythonAnalysis($fullPath1, $outDir1);
            $result2 = $this->runPythonAnalysis($fullPath2, $outDir2);
            return view('compare', [
                'result1' => $result1,
                'result2' => $result2,
                'name1' => $request->file('audio1')->getClientOriginalName(),
                'name2' => $request->file('audio2')->getClientOriginalName(),
            ]);
        } catch (\Exception $e) {
            return back()->withErrors(['audio' => 'Analysis failed: ' . $e->getMessage()])->withInput();
        }
    }

    public function exportReport(Request $request)
    {
        $format = $request->input('format', 'json');
        $data = [
            'predicted_level' => $request->input('predicted_level'),
            'confidence' => (float) $request->input('confidence'),
            'probabilities' => json_decode($request->input('probabilities', '{}'), true) ?: [],
            'group_contributions' => json_decode($request->input('group_contributions', '{}'), true) ?: [],
            'top_features' => json_decode($request->input('top_features', '[]'), true) ?: [],
            'generated_at' => now()->toIso8601String(),
        ];

        if ($format === 'pdf') {
            if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
                $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('report-pdf', $data);
                return $pdf->download('urbnoise-x-report-' . date('Y-m-d-His') . '.pdf');
            }
            return redirect()->route('analyze')->with('error', 'PDF export requires barryvdh/laravel-dompdf. Use JSON export or run: composer require barryvdh/laravel-dompdf');
        }

        return response()->json($data, 200, [
            'Content-Disposition' => 'attachment; filename="urbnoise-x-report-' . date('Y-m-d-His') . '.json"',
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    }

    private function runPythonAnalysis(string $audioPath, string $outputDir): array
    {
        $script = base_path(env('PYTHON_SCRIPT', 'scripts/analyze_audio.py'));
        $python = env('PYTHON_BIN', 'python');
        if ($python !== 'python' && !preg_match('/^([a-zA-Z]:\\\\|\/)/', $python)) {
            $python = base_path($python);
        }

        if (!is_file($script)) {
            throw new \RuntimeException('Python analysis script not found: ' . $script);
        }

        $process = new Process([
            $python,
            $script,
            '--audio',
            $audioPath,
            '--output-dir',
            $outputDir,
        ], base_path(), null, null, 60);

        $process->run();

        if (!$process->isSuccessful()) {
            throw new \RuntimeException('Python script failed: ' . $process->getErrorOutput());
        }

        $json = $process->getOutput();
        $decoded = json_decode($json, true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            throw new \RuntimeException('Invalid JSON from Python script: ' . $json);
        }

        return $decoded;
    }
}
