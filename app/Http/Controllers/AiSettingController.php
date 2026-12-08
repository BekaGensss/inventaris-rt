<?php

namespace App\Http\Controllers;

use App\Models\AiSetting;
use App\Services\AiVisionService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\View\View;

class AiSettingController extends Controller
{
    public function index(): View
    {
        $activeSetting = AiSetting::with('updater')->where('is_active', true)->latest('id')->first();
        $envFallback = (bool) (env('GEMINI_API_KEY') || env('OPENAI_API_KEY'));

        return view('ai.index', compact('activeSetting', 'envFallback'));
    }

    public function store(Request $request, AiVisionService $ai): RedirectResponse
    {
        $validated = $request->validate([
            'api_key' => ['required', 'string', 'min:12', 'max:300'],
        ], [
            'api_key.required' => 'Masukkan API Key AI terlebih dahulu.',
            'api_key.min' => 'Format API Key terlalu pendek.',
        ]);

        $rawKey = trim($validated['api_key']);
        $detected = $ai->detectProvider($rawKey, true);

        AiSetting::where('is_active', true)->update(['is_active' => false]);

        AiSetting::create([
            'provider' => $detected['provider'],
            'provider_label' => $detected['label'],
            'model' => $detected['model'],
            'encrypted_api_key' => Crypt::encryptString($rawKey),
            'masked_key' => AiSetting::maskKey($rawKey),
            'is_active' => true,
            'updated_by' => Auth::id(),
        ]);

        return redirect()
            ->route('ai.settings.index')
            ->with('success', "API Key berhasil terdeteksi otomatis sebagai {$detected['label']} ({$detected['model']}) dan disimpan terenkripsi.");
    }

    public function destroy(): RedirectResponse
    {
        AiSetting::where('is_active', true)->update(['is_active' => false]);

        return redirect()
            ->route('ai.settings.index')
            ->with('success', 'API Key AI dinonaktifkan. Sistem sekarang memakai Mode Smart Scan Lokal.');
    }
}
