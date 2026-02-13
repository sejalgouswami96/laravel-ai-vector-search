<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class EmbeddingService
{
    private string $apiKey;
    private string $model;

    public function __construct()
    {
        $this->apiKey = config('services.huggingface.key', '');
        $this->model = config('services.huggingface.embedding_model', 'sentence-transformers/all-MiniLM-L6-v2');
    }

    public function embed(string $text): ?array
    {
        $text = trim($text);
        if ($text === '' || $this->apiKey === '') {
            return null;
        }

        $response = Http::withToken($this->apiKey)
                    ->acceptJson()
                    ->timeout(60)
                    ->post(
                        "https://router.huggingface.co/hf-inference/models/{$this->model}/pipeline/feature-extraction",
                        [
                            "inputs" => $text,
                            "options" => [
                                "wait_for_model" => true
                            ]
                        ]
                    );
        if (!$response->successful()) {
            if (config('app.debug')) {
                Log::debug('Hugging Face embedding: HTTP error', [
                    'status' => $response->status(),
                    'body' => $response->body(),
                ]);
            }
            return null;
        }

        $body = $response->body();
        $data = $response->json();
        if ($data === null && $body !== '') {
            $data = json_decode($body, true);
        }
        if (!is_array($data)) {
            if (config('app.debug') && $body !== '') {
                Log::debug('Hugging Face embedding: invalid or empty JSON', ['body' => $body]);
            }
            return null;
        }
        if (isset($data['error'])) {
            return null;
        }
        if (isset($data['embedding']) && is_array($data['embedding'])) {
            return $this->normalizeVector($data['embedding']);
        }
        if (isset($data[0])) {
            $first = $data[0];
            if (is_array($first) && $this->isNumericVector($first)) {
                return $this->normalizeVector($first);
            }
            if (is_array($first) && isset($first['embedding'])) {
                return $this->normalizeVector($first['embedding']);
            }
        }
        if ($this->isNumericVector($data)) {
            return $this->normalizeVector($data);
        }
        if (config('app.debug')) {
            Log::debug('Hugging Face embedding: unexpected response shape', ['body' => $data]);
        }
        return null;
    }

    private function isNumericVector(array $a): bool
    {
        foreach ($a as $v) {
            if (!is_int($v) && !is_float($v)) {
                return false;
            }
        }
        return true;
    }

    private function normalizeVector(array $a): array
    {
        return array_map(fn ($v) => (float) $v, array_values($a));
    }

    public function cosineSimilarity(array $a, array $b): float
    {
        if (count($a) !== count($b) || count($a) === 0) {
            return 0.0;
        }
        $dot = 0.0;
        $normA = 0.0;
        $normB = 0.0;
        foreach ($a as $i => $v) {
            $w = $b[$i] ?? 0;
            $dot += $v * $w;
            $normA += $v * $v;
            $normB += $w * $w;
        }
        $norm = sqrt($normA) * sqrt($normB);
        return $norm > 0 ? $dot / $norm : 0.0;
    }
}
