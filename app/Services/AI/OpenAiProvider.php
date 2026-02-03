<?php

namespace App\Services\AI;

use Illuminate\Support\Facades\Http;

class OpenAiProvider implements AiProviderInterface
{
    protected $apiKey;

    public function __construct()
    {
        $this->apiKey = config('services.openai.key');
    }

    public function analyzeText(string $text, array $rubric): array
    {
        // TODO: Implement OpenAI API call
        // Mock response for now
        return [
            'question_1' => [
                'marks' => 5,
                'explanation' => 'The student correctly identified the key concepts.',
                'confidence' => 'High'
            ],
        ];
    }
}
