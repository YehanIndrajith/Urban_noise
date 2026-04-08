<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>URBNOISE-X Report</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; padding: 24px; }
        h1 { font-size: 18px; color: #0f172a; margin-bottom: 8px; }
        h2 { font-size: 14px; color: #334155; margin-top: 20px; margin-bottom: 8px; }
        .meta { color: #64748b; font-size: 10px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #cbd5e1; padding: 6px 10px; text-align: left; }
        th { background: #f1f5f9; }
        .note { font-style: italic; color: #64748b; margin-top: 16px; font-size: 10px; }
    </style>
</head>
<body>
    <h1>URBNOISE-X: Urban Noise Analysis Report</h1>
    <p class="meta">Generated at {{ $generated_at ?? now()->toIso8601String() }}</p>

    <h2>Prediction</h2>
    <p><strong>Predicted noise level:</strong> {{ $predicted_level ?? '—' }}</p>
    <p><strong>Confidence:</strong> {{ isset($confidence) ? round($confidence * 100, 1) . '%' : '—' }}</p>

    <h2>Class probabilities</h2>
    <table>
        <tr><th>Class</th><th>Probability</th></tr>
        @foreach($probabilities ?? [] as $class => $prob)
            <tr><td>{{ $class }}</td><td>{{ number_format($prob, 2) }}</td></tr>
        @endforeach
    </table>

    <h2>Group contributions</h2>
    <table>
        <tr><th>Group</th><th>Contribution</th></tr>
        @foreach($group_contributions ?? [] as $group => $val)
            <tr><td>{{ $group }}</td><td>{{ number_format($val * 100, 1) }}%</td></tr>
        @endforeach
    </table>

    <h2>Top 5 features</h2>
    <table>
        <tr><th>#</th><th>Feature</th><th>Effect</th></tr>
        @foreach($top_features ?? [] as $i => $f)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $f['name'] ?? '' }}</td>
                <td>{{ ($f['effect'] ?? '') === 'increase' ? 'Increase' : 'Decrease' }}</td>
            </tr>
        @endforeach
    </table>

    <p class="note">This is relative noise prediction from audio, not calibrated dB measurement.</p>
</body>
</html>
