# URBNOISE-X: Urban Noise Analysis (Explainable Prototype)

Multi-page Laravel web app for uploading urban audio clips (≤4s), running a Python ML script to predict noise level (Low / Medium / High), and displaying Explainable AI (SHAP-style) metrics.

## Requirements

- PHP 8.2+ (e.g. Laragon)
- Composer
- Python 3.8+ with pip
- Node/npm optional (Tailwind/Chart.js loaded via CDN)

## Setup

### 1. Laravel

```bash
cd c:\laragon\www\Urban_noise
composer install
php artisan key:generate
php artisan storage:link
```

Optional (for PDF export):

```bash
composer require barryvdh/laravel-dompdf
```

Then register in `config/app.php` under `providers`: `Barryvdh\DomPDF\ServiceProvider::class`, and under `aliases`: `'PDF' => Barryvdh\DomPDF\Facade\Pdf::class`.

### 2. Python

```bash
pip install -r scripts/requirements.txt
```

Or: `pip install numpy librosa matplotlib`

### 3. Environment

Copy `.env.example` to `.env` if needed. Set `APP_URL` to your local URL (e.g. `http://urban_noise.test`). Optional:

- `PYTHON_SCRIPT=scripts/analyze_audio.py`
- `PYTHON_BIN=python` (or `py`, `python3` as required)

### 4. Run

Point the document root to `public/` (Laragon: project root is fine if it routes to `public`). Open the app in the browser.

- **Analyze**: Upload one .wav or .mp3 → view prediction, confidence, probabilities, group contributions, top 5 features, waveform/mel images, and export report (JSON or PDF).
- **Compare Clips**: Upload two clips → side-by-side group contributions (Acoustic, Activity-Proxy, Contextual).

## Project structure

- `app/Http/Controllers/NoiseAnalysisController.php` – uploads, calls Python script, export.
- `resources/views/analyze.blade.php` – main Analyze page (5 sections).
- `resources/views/compare.blade.php` – Compare Clips page.
- `scripts/analyze_audio.py` – loads audio, extracts features, mock prediction + SHAP-style output, generates waveform and mel-spectrogram images. Replace the mock model with your real classifier and SHAP for production.

## Notes

- Audio is stored under `storage/app/public/audio_uploads/`. Run `php artisan storage:link` so `public/storage` points to it.
- The disclaimer *“This is relative noise prediction from audio, not calibrated dB measurement.”* is shown on the Analyze page and in the PDF report.
