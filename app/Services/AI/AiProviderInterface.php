<?php

namespace App\Services\AI;

interface AiProviderInterface
{
    public function analyzeText(string $text, array $rubric): array;
}
