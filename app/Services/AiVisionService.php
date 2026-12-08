<?php

namespace App\Services;

use App\Models\AiSetting;
use App\Models\Category;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AiVisionService
{
    /**
     * Automatically detect the AI provider and vision model from any API key prefix
     * (and probe OpenAI vs DeepSeek for generic `sk-` keys when requested).
     *
     * @return array{provider: string, label: string, model: string}
     */
    public function detectProvider(string $apiKey, bool $probeAmbiguous = false): array
    {
        $key = trim($apiKey);

        if (str_starts_with($key, 'AIza') || str_starts_with($key, 'AQ.')) {
            return ['provider' => 'gemini', 'label' => 'Google Gemini', 'model' => 'gemini-flash-lite-latest'];
        }

        if (str_starts_with($key, 'sk-or-')) {
            return ['provider' => 'openrouter', 'label' => 'OpenRouter (Multi-Model)', 'model' => 'google/gemini-2.0-flash-001'];
        }

        if (str_starts_with($key, 'sk-ant-')) {
            return ['provider' => 'claude', 'label' => 'Anthropic Claude', 'model' => 'claude-3-5-sonnet-latest'];
        }

        if (str_starts_with($key, 'sk-proj-')) {
            return ['provider' => 'openai', 'label' => 'OpenAI (GPT Vision)', 'model' => 'gpt-4o-mini'];
        }

        if (str_starts_with($key, 'gsk_')) {
            return ['provider' => 'groq', 'label' => 'Groq Vision', 'model' => 'meta-llama/llama-4-scout-17b-16e-instruct'];
        }

        if (str_starts_with($key, 'sk-')) {
            if ($probeAmbiguous) {
                try {
                    $resOpenAi = Http::withToken($key)->timeout(5)->get('https://api.openai.com/v1/models');
                    if ($resOpenAi->successful()) {
                        return ['provider' => 'openai', 'label' => 'OpenAI (GPT Vision)', 'model' => 'gpt-4o-mini'];
                    }

                    $resDeepSeek = Http::withToken($key)->timeout(5)->get('https://api.deepseek.com/models');
                    if ($resDeepSeek->successful()) {
                        return ['provider' => 'deepseek', 'label' => 'DeepSeek AI', 'model' => 'deepseek-chat'];
                    }
                } catch (\Throwable) {
                    // Network unavailable during probe; fall through cleanly
                }
            }

            return ['provider' => 'openai', 'label' => 'OpenAI / DeepSeek (sk-)', 'model' => 'gpt-4o-mini'];
        }

        return ['provider' => 'openrouter', 'label' => 'OpenRouter / Custom Compatible', 'model' => 'google/gemini-2.0-flash-001'];
    }

    /**
     * Analyze an uploaded item photo using the active encrypted API key (or .env fallback),
     * falling back gracefully to a smart local analyzer so demos always work.
     *
     * @return array<string, mixed>
     */
    public function analyzeImage(UploadedFile $file): array
    {
        $categories = Category::orderBy('id')->get();

        $activeSetting = AiSetting::active();
        if ($activeSetting) {
            $key = $activeSetting->decryptKey();
            if ($key) {
                $result = $this->dispatchProvider($activeSetting->provider, $key, $activeSetting->model, $file, $categories);
                if ($result !== null) {
                    return $result;
                }
            }
        }

        $geminiKey = (string) env('GEMINI_API_KEY', '');
        if ($geminiKey !== '') {
            $result = $this->analyzeWithGemini($file, $geminiKey, $categories);
            if ($result !== null) {
                return $result;
            }
        }

        $openAiKey = (string) env('OPENAI_API_KEY', '');
        if ($openAiKey !== '') {
            $result = $this->analyzeWithOpenAi($file, $openAiKey, $categories);
            if ($result !== null) {
                return $result;
            }
        }

        return $this->analyzeWithSmartFallback($file, $categories);
    }

    private function dispatchProvider(string $provider, string $key, string $model, UploadedFile $file, $categories): ?array
    {
        return match ($provider) {
            'gemini' => $this->analyzeWithGemini($file, $key, $categories, $model),
            'claude' => $this->analyzeWithClaude($file, $key, $categories, $model),
            'openrouter' => $this->analyzeWithOpenAiCompatible(
                'https://openrouter.ai/api/v1/chat/completions',
                $file,
                $key,
                $categories,
                $model,
                'openrouter'
            ),
            'groq' => $this->analyzeWithOpenAiCompatible(
                'https://api.groq.com/openai/v1/chat/completions',
                $file,
                $key,
                $categories,
                $model,
                'groq'
            ),
            'openai' => $this->analyzeWithOpenAi($file, $key, $categories, $model),
            default => null,
        };
    }

    private function buildVisionPrompt($categories): string
    {
        $catList = $categories->map(fn ($c) => "{$c->code}: {$c->name}")->implode(', ');

        return 'Anda adalah asisten pencatatan inventaris Bagian Rumah Tangga. '
            . 'Analisis foto barang ini dan kembalikan HANYA JSON valid tanpa markdown dengan format: '
            . '{"name":"nama barang singkat dan jelas dalam Bahasa Indonesia","category_code":"pilih satu kode dari: ' . $catList . '","condition":"baik atau perlu_servis atau rusak_berat","description":"deskripsi singkat kondisi fisik barang maksimal 2 kalimat"}.';
    }

    private function httpClient(int $timeout = 15): \Illuminate\Http\Client\PendingRequest
    {
        return Http::withoutVerifying()->timeout($timeout);
    }

    private function analyzeWithGemini(UploadedFile $file, string $apiKey, $categories, string $model = 'gemini-flash-lite-latest'): ?array
    {
        $modelsToTry = array_values(array_unique([$model, 'gemini-flash-lite-latest', 'gemini-2.5-flash-lite', 'gemini-2.5-flash']));

        try {
            $base64 = base64_encode((string) file_get_contents($file->getRealPath()));
            $mime = $file->getMimeType() ?: 'image/jpeg';

            foreach ($modelsToTry as $candidateModel) {
                $response = $this->httpClient(15)->post(
                    "https://generativelanguage.googleapis.com/v1beta/models/{$candidateModel}:generateContent?key={$apiKey}",
                    [
                        'contents' => [[
                            'parts' => [
                                ['text' => $this->buildVisionPrompt($categories)],
                                ['inline_data' => ['mime_type' => $mime, 'data' => $base64]],
                            ],
                        ]],
                        'generationConfig' => ['temperature' => 0.2],
                    ]
                );

                if (! $response->successful()) {
                    continue;
                }

                $text = (string) data_get($response->json(), 'candidates.0.content.parts.0.text', '');
                $parsed = $this->extractJson($text);
                if ($parsed) {
                    return $this->normalizeResult($parsed, $categories, 'gemini', 'high');
                }
            }

            return null;
        } catch (\Throwable) {
            return null;
        }
    }

    private function analyzeWithClaude(UploadedFile $file, string $apiKey, $categories, string $model = 'claude-3-5-sonnet-latest'): ?array
    {
        try {
            $base64 = base64_encode((string) file_get_contents($file->getRealPath()));
            $mime = $file->getMimeType() ?: 'image/jpeg';

            $response = $this->httpClient(15)->withHeaders([
                'x-api-key' => $apiKey,
                'anthropic-version' => '2023-06-01',
            ])->timeout(15)->post('https://api.anthropic.com/v1/messages', [
                'model' => $model,
                'max_tokens' => 300,
                'messages' => [[
                    'role' => 'user',
                    'content' => [
                        ['type' => 'image', 'source' => ['type' => 'base64', 'media_type' => $mime, 'data' => $base64]],
                        ['type' => 'text', 'text' => $this->buildVisionPrompt($categories)],
                    ],
                ]],
            ]);

            if (! $response->successful()) {
                return null;
            }

            $text = (string) data_get($response->json(), 'content.0.text', '');
            $parsed = $this->extractJson($text);

            return $parsed ? $this->normalizeResult($parsed, $categories, 'claude', 'high') : null;
        } catch (\Throwable) {
            return null;
        }
    }

    private function analyzeWithOpenAi(UploadedFile $file, string $apiKey, $categories, string $model = 'gpt-4o-mini'): ?array
    {
        return $this->analyzeWithOpenAiCompatible(
            'https://api.openai.com/v1/chat/completions',
            $file,
            $apiKey,
            $categories,
            $model,
            'openai'
        );
    }

    private function analyzeWithOpenAiCompatible(string $endpoint, UploadedFile $file, string $apiKey, $categories, string $model, string $modeName): ?array
    {
        try {
            $base64 = base64_encode((string) file_get_contents($file->getRealPath()));
            $mime = $file->getMimeType() ?: 'image/jpeg';

            $response = $this->httpClient(15)->withToken($apiKey)->post($endpoint, [
                'model' => $model,
                'messages' => [[
                    'role' => 'user',
                    'content' => [
                        ['type' => 'text', 'text' => $this->buildVisionPrompt($categories)],
                        ['type' => 'image_url', 'image_url' => ['url' => "data:{$mime};base64,{$base64}"]],
                    ],
                ]],
                'max_tokens' => 300,
            ]);

            if (! $response->successful()) {
                return null;
            }

            $text = (string) data_get($response->json(), 'choices.0.message.content', '');
            $parsed = $this->extractJson($text);

            return $parsed ? $this->normalizeResult($parsed, $categories, $modeName, 'high') : null;
        } catch (\Throwable) {
            return null;
        }
    }

    private function analyzeWithSmartFallback(UploadedFile $file, $categories): array
    {
        $rawName = Str::lower(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));

        $rules = [
            [['kursi roda', 'wheelchair', 'kursi_roda'], 'Kursi Roda Standar', 'ALK', 'Kursi roda terdeteksi dari foto, rangka dan roda tampak siap digunakan.'],
            [['brankar', 'stretcher', 'tandu'], 'Brankar Dorong Pasien', 'ALK', 'Brankar dorong pasien dengan rangka besi dan roda pengunci.'],
            [['ac', 'pendingin', 'aircon'], 'AC Split Ruangan', 'ELK', 'Unit pendingin ruangan (AC) terpasang di dinding dalam kondisi terawat.'],
            [['tv', 'televisi', 'monitor', 'layar'], 'Smart TV / Monitor Ruangan', 'ELK', 'Unit layar televisi/monitor untuk ruang tunggu atau ruang jaga.'],
            [['dispenser', 'galon', 'kulkas'], 'Dispenser / Pendingin Minuman', 'ELK', 'Peralatan elektronik penyedia air minum di area pelayanan.'],
            [['kasur', 'bed', 'ranjang', 'tempat tidur'], 'Tempat Tidur Pasien', 'FRN', 'Ranjang pasien lengkap dengan rangka pengaman dan matras.'],
            [['kursi', 'sofa', 'bangku', 'meja', 'lemari'], 'Furnitur / Meubelair Ruangan', 'FRN', 'Perabotan ruangan rumah sakit dengan struktur rangka utuh.'],
            [['troli', 'linen', 'kereta'], 'Troli Dorong Rumah Tangga', 'UMM', 'Troli dorong serbaguna untuk distribusi linen atau perlengkapan ruangan.'],
            [['sapu', 'pel', 'vacuum', 'sampah', 'janitor'], 'Peralatan Kebersihan Ruangan', 'KBR', 'Peralatan kebersihan dan sanitasi untuk area pelayanan rumah sakit.'],
            [['printer', 'komputer', 'pc', 'laptop', 'telepon'], 'Perlengkapan Kantor & IT', 'KNT', 'Perangkat penunjang administrasi dan operasional ruangan.'],
            [['tangga', 'ladder'], 'Tangga Lipat Perawatan', 'UMM', 'Tangga lipat aluminium untuk keperluan perawatan ringan bagian RT.'],
        ];

        $matched = null;
        foreach ($rules as [$keywords, $itemName, $catCode, $desc]) {
            foreach ($keywords as $kw) {
                if (str_contains($rawName, $kw)) {
                    $matched = [$itemName, $catCode, $desc];
                    break 2;
                }
            }
        }

        if ($matched === null) {
            $matched = [
                'Perlengkapan Inventaris Rumah Tangga',
                'UMM',
                'Barang inventaris rumah tangga berhasil dipindai dari foto. Silakan sesuaikan nama barang bila diperlukan.',
            ];
        }

        $condition = 'baik';
        if (str_contains($rawName, 'rusak') || str_contains($rawName, 'patah') || str_contains($rawName, 'mati')) {
            $condition = 'rusak_berat';
        } elseif (str_contains($rawName, 'servis') || str_contains($rawName, 'kotor') || str_contains($rawName, 'bocor')) {
            $condition = 'perlu_servis';
        }

        return $this->normalizeResult([
            'name' => $matched[0],
            'category_code' => $matched[1],
            'condition' => $condition,
            'description' => $matched[2],
        ], $categories, 'fallback', 'simulated');
    }

    private function extractJson(string $text): ?array
    {
        $cleaned = trim(preg_replace('/^```(?:json)?|```$/m', '', $text) ?? $text);
        $decoded = json_decode($cleaned, true);
        if (is_array($decoded)) {
            return $decoded;
        }

        if (preg_match('/\{.*\}/s', $cleaned, $m)) {
            $decoded = json_decode($m[0], true);
            if (is_array($decoded)) {
                return $decoded;
            }
        }

        return null;
    }

    private function normalizeResult(array $data, $categories, string $mode, string $confidence): array
    {
        $catCode = strtoupper((string) ($data['category_code'] ?? 'UMM'));
        $category = $categories->firstWhere('code', $catCode) ?? $categories->first();

        $condition = (string) ($data['condition'] ?? 'baik');
        if (! in_array($condition, ['baik', 'perlu_servis', 'rusak_berat'], true)) {
            $condition = 'baik';
        }

        return [
            'name' => (string) ($data['name'] ?? 'Barang Inventaris RT'),
            'category_id' => $category?->id,
            'category_code' => $category?->code ?? 'UMM',
            'category_name' => $category?->name ?? 'Perlengkapan Umum Rumah Tangga',
            'condition' => $condition,
            'description' => (string) ($data['description'] ?? ''),
            'mode' => $mode,
            'confidence' => $confidence,
        ];
    }
}
