#!/usr/bin/env python3
import os
import tempfile
os.environ['MPLCONFIGDIR'] = tempfile.gettempdir()
if 'USERPROFILE' not in os.environ:
    os.environ['USERPROFILE'] = tempfile.gettempdir()
import sys
import json
import argparse
import warnings
import pickle

warnings.filterwarnings('ignore')

try:
    import numpy as np
    import pandas as pd
    import librosa
    import librosa.display
    import matplotlib
    matplotlib.use('Agg')
    import matplotlib.pyplot as plt
    from scipy.stats import skew, kurtosis
    import shap
except ImportError as e:
    print(json.dumps({'error': f"Missing dependencies: {e}. Please ensure scikit-learn, pandas, shap, scipy are installed."}), file=sys.stderr)
    sys.exit(1)

def spectral_entropy(S):
    denominator = np.sum(S, axis=0, keepdims=True)
    denominator = np.where(denominator == 0, 1e-10, denominator)
    ps = S / denominator
    ps = np.where(ps == 0, 1e-10, ps)
    entropy = -np.sum(ps * np.log2(ps), axis=0)
    return np.mean(entropy)

def extract_features(y, sr):
    spectral_centroid  = np.mean(librosa.feature.spectral_centroid(y=y, sr=sr))
    spectral_bandwidth = np.mean(librosa.feature.spectral_bandwidth(y=y, sr=sr))
    spectral_rolloff   = np.mean(librosa.feature.spectral_rolloff(y=y, sr=sr))
    n_bands_safe = min(6, int(np.log2(sr / 200)) - 1)
    n_bands_safe = max(1, n_bands_safe)
    spectral_contrast = np.mean(librosa.feature.spectral_contrast(y=y, sr=sr, n_bands=n_bands_safe))
    mfccs              = librosa.feature.mfcc(y=y, sr=sr, n_mfcc=13)
    mfcc_means         = np.mean(mfccs, axis=1)
    mfcc_stds          = np.std(mfccs, axis=1)

    rms          = librosa.feature.rms(y=y)
    rms_mean     = np.mean(rms)
    loudness     = np.mean(librosa.amplitude_to_db(rms))
    zcr          = np.mean(librosa.feature.zero_crossing_rate(y))
    onset_env    = librosa.onset.onset_strength(y=y, sr=sr)
    onset_env_mean = np.mean(onset_env)
    onset_frames = librosa.onset.onset_detect(onset_envelope=onset_env, sr=sr)
    duration_s   = len(y) / sr
    onset_rate   = len(onset_frames) / duration_s if duration_s > 0 else 0.0
    energy_variability = np.std(rms)
    temporal_fluct     = np.std(onset_env)

    S, _         = librosa.magphase(librosa.stft(y))
    spec_entropy = spectral_entropy(S)
    spec_flat    = np.mean(librosa.feature.spectral_flatness(S=S))

    hop_lt = max(1, sr)
    fl_lt  = max(1, sr)
    rms_lt = librosa.feature.rms(y=y, frame_length=fl_lt, hop_length=hop_lt).flatten()
    lt_energy_var = np.std(rms_lt)

    sc_vals = librosa.feature.spectral_centroid(y=y, sr=sr).flatten()
    fd_mean = np.mean(sc_vals)
    fd_var  = np.var(sc_vals)
    fd_skew = float(skew(sc_vals))
    fd_kurt = float(kurtosis(sc_vals))

    features = {
        'spectral_centroid' : spectral_centroid,
        'spectral_bandwidth': spectral_bandwidth,
        'spectral_rolloff'  : spectral_rolloff,
        'spectral_contrast' : spectral_contrast,
        **{f'mfcc_{i+1}':      mfcc_means[i] for i in range(13)},
        **{f'mfcc_{i+1}_std':  mfcc_stds[i]  for i in range(13)},
        'rms'               : rms_mean,
        'loudness'          : loudness,
        'zero_crossing_rate': zcr,
        'onset_envelope'    : onset_env_mean,
        'onset_rate'        : onset_rate,
        'energy_variability': energy_variability,
        'temporal_fluct'    : temporal_fluct,
        'spectral_entropy'    : spec_entropy,
        'spectral_flatness'   : spec_flat,
        'long_term_energy_var': lt_energy_var,
        'freq_dist_mean'      : fd_mean,
        'freq_dist_var'       : fd_var,
        'freq_dist_skew'      : fd_skew,
        'freq_dist_kurt'      : fd_kurt,
    }
    return features

def plot_waveform(y, sr, out_path: str):
    fig, ax = plt.subplots(figsize=(10, 2.5))
    librosa.display.waveshow(y, sr=sr, ax=ax, color='#2563eb')
    ax.set_xlabel('Time (s)')
    ax.set_ylabel('Amplitude')
    ax.set_title('Waveform')
    fig.tight_layout()
    fig.savefig(out_path, dpi=100, bbox_inches='tight')
    plt.close(fig)


def plot_mel_spectrogram(y, sr, out_path: str):
    mel = librosa.feature.melspectrogram(y=y, sr=sr, n_mels=128, fmax=8000)
    mel_db = librosa.power_to_db(mel, ref=np.max)
    fig, ax = plt.subplots(figsize=(10, 4))
    img = librosa.display.specshow(mel_db, sr=sr, x_axis='time', y_axis='mel', ax=ax, cmap='magma')
    fig.colorbar(img, ax=ax, format='%+2.0f dB')
    ax.set_title('Mel-spectrogram')
    fig.tight_layout()
    fig.savefig(out_path, dpi=100, bbox_inches='tight')
    plt.close(fig)

def main():
    parser = argparse.ArgumentParser()
    parser.add_argument('--audio', required=True, help='Path to audio file')
    parser.add_argument('--output-dir', required=True, help='Directory for waveform and mel images')
    args = parser.parse_args()

    if not os.path.isfile(args.audio):
        print(json.dumps({'error': 'File not found: ' + args.audio}), file=sys.stderr)
        sys.exit(1)

    try:
        y, sr = librosa.load(args.audio, sr=None, mono=True, duration=4.0)
    except Exception as e:
        print(json.dumps({'error': str(e)}), file=sys.stderr)
        sys.exit(1)
        
    duration = librosa.get_duration(y=y, sr=sr)
        
    # Extract
    features_dict = extract_features(y, sr)
    feature_names = None
    
    # Load model
    model_path = os.path.join(os.path.dirname(os.path.abspath(__file__)), 'model', 'urbnoise_x_model.pkl')
    try:
        with open(model_path, 'rb') as f:
            artifacts = pickle.load(f)
        model = artifacts['model']
        scaler = artifacts['scaler']
        le = artifacts['label_encoder']
        feature_names = artifacts['feature_names']
        afg_f = set(artifacts.get('afg_features', []))
        apfg_f = set(artifacts.get('apfg_features', []))
        cpfg_f = set(artifacts.get('cpfg_features', []))
    except Exception as e:
        print(json.dumps({'error': f"Failed to load model: {e}"}), file=sys.stderr)
        sys.exit(1)

    # Format dataframe correctly based on expected feature names
    df = pd.DataFrame([features_dict])
    if feature_names:
        df = df[feature_names] # reorder columns to match scaler/model training
        
    X_scaled = scaler.transform(df)
    
    # Predict
    predicted_idx = model.predict(X_scaled)[0]
    predicted_class = le.inverse_transform([predicted_idx])[0]
    
    probs = model.predict_proba(X_scaled)[0]
    confidence = float(np.max(probs))
    class_names = list(le.classes_)
    
    # SHAP Explainability
    explainer = shap.TreeExplainer(model)
    shap_values = explainer.shap_values(X_scaled)
    # Binary classification can return list or array. RF multi-class returns list of arrays per class.
    if isinstance(shap_values, list):
        # We pick the shap values driving the PREDICTED class
        shap_vals_for_pred = shap_values[predicted_idx][0]
    else:
        if len(shap_values.shape) == 3:
            shap_vals_for_pred = shap_values[0, :, predicted_idx]
        else:
            shap_vals_for_pred = shap_values[0]

    # Calculate group contributions (normalize sum to 1)
    afg_val = apfg_val = cpfg_val = 0.0
    feature_effects = []
    
    for i, fname in enumerate(df.columns):
        val = float(shap_vals_for_pred[i])
        abs_val = abs(val)
        
        if fname in afg_f:
            afg_val += abs_val
        elif fname in apfg_f:
            apfg_val += abs_val
        elif fname in cpfg_f:
            cpfg_val += abs_val
        else:
            afg_val += abs_val # fallback
            
        feature_effects.append({
            'name': fname,
            'effect': 'increase' if val > 0 else 'decrease',
            'magnitude': abs_val
        })
        
    total_shap = afg_val + apfg_val + cpfg_val
    if total_shap == 0: total_shap = 1e-9
    
    groups = {
        'Acoustic': round(afg_val / total_shap, 2),
        'Activity-Proxy': round(apfg_val / total_shap, 2),
        'Contextual': round(cpfg_val / total_shap, 2),
    }
    
    # Top 5 features
    feature_effects.sort(key=lambda x: x['magnitude'], reverse=True)
    top5 = feature_effects[:5]
    
    # Gen plots
    base_name = os.path.splitext(os.path.basename(args.audio))[0]
    waveform_path = os.path.join(args.output_dir, base_name + '_waveform.png')
    mel_path = os.path.join(args.output_dir, base_name + '_mel.png')
    plot_waveform(y, sr, waveform_path)
    plot_mel_spectrogram(y, sr, mel_path)

    out_dir_basename = os.path.basename(args.output_dir.rstrip(os.sep))
    waveform_rel = f"{out_dir_basename}/{base_name}_waveform.png"
    mel_rel = f"{out_dir_basename}/{base_name}_mel.png"

    result = {
        'duration_seconds': round(duration, 2),
        'sample_rate': int(sr),
        'predicted_class': predicted_class,
        'confidence': round(confidence, 2),
        'probabilities': dict(zip(class_names, [round(p, 2) for p in probs])),
        'group_contributions': groups,
        'top_5_features': [{'name': f['name'], 'effect': f['effect']} for f in top5],
        'waveform_path': waveform_rel,
        'mel_path': mel_rel,
        'dominant_group': max(groups, key=groups.get),
    }
    print(json.dumps(result))

if __name__ == '__main__':
    main()
