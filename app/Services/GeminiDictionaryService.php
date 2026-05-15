<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class GeminiDictionaryService
{
    /**
     * @return array{definition: string, example: string}
     */
    public function generateForWord(string $word): array
    {
        $apiKey = config('services.gemini.api_key');
        $model = config('services.gemini.model', 'gemini-2.5-flash');

        if (blank($apiKey)) {
            throw new RuntimeException('Gemini API key is not configured.');
        }

        $response = Http::timeout(20)
            ->withHeaders([
                'x-goog-api-key' => $apiKey,
            ])
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent", [
                'contents' => [
                    [
                        'parts' => [
                            [
                                'text' => $this->buildPrompt($word),
                            ],
                        ],
                    ],
                ],
                'generationConfig' => [
                    'temperature' => 0.2,
                    'responseMimeType' => 'application/json',
                ],
            ]);

        if (! $response->successful()) {
            throw new RuntimeException('Gemini request failed.');
        }

        $text = $response->json('candidates.0.content.parts.0.text');

        if (! is_string($text) || trim($text) === '') {
            throw new RuntimeException('Gemini returned an empty response.');
        }

        $data = json_decode($this->stripCodeFence($text), true);

        if (! is_array($data)) {
            throw new RuntimeException('Gemini returned invalid JSON.');
        }

        $definition = $this->normalize($data['definition'] ?? null);
        $example = $this->normalize($data['example_sentence'] ?? null);

        if ($definition === null || $example === null) {
            throw new RuntimeException('Gemini response is missing required fields.');
        }

        return [
            'definition' => $definition,
            'example' => $example,
        ];
    }

    protected function buildPrompt(string $word): string
    {
        return <<<PROMPT
Create spelling-bee support text for the English word "{$word}".

Return only valid JSON with this exact shape:
{
  "definition": "short, simple dictionary-style definition",
  "example_sentence": "clear sentence using the word naturally"
}

Rules:
- The definition must be accurate, concise, and beginner-friendly.
- Do not include the word itself in the definition unless unavoidable.
- The example sentence must include the word "{$word}" exactly once.
- Do not add markdown or extra explanation.
PROMPT;
    }

    protected function stripCodeFence(string $text): string
    {
        $text = trim($text);

        if (Str::startsWith($text, '```')) {
            $text = preg_replace('/^```(?:json)?\s*/i', '', $text) ?? $text;
            $text = preg_replace('/\s*```$/', '', $text) ?? $text;
        }

        return trim($text);
    }

    protected function normalize(mixed $value): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $value = trim(preg_replace('/\s+/', ' ', strip_tags($value)) ?? '');

        return $value === '' ? null : Str::ucfirst($value);
    }
}
