<?php

namespace App\Services;

use App\Models\Submission;
use App\Models\Assessment;
use App\Services\AI\AiProviderInterface;
use App\Models\QuestionScore;

class MarkingService
{
    protected $aiProvider;
    protected $extractionService;

    public function __construct(AiProviderInterface $aiProvider, ExtractionService $extractionService)
    {
        $this->aiProvider = $aiProvider;
        $this->extractionService = $extractionService;
    }

    public function markSubmission(Submission $submission)
    {
        // 1. Extract text from submission files
        $fullText = "";
        foreach ($submission->files as $file) {
            $text = $this->extractionService->extractText($file->file_path);
            $file->update(['extracted_text' => $text]);
            $fullText .= $text . "\n";
        }

        // 2. Get Rubric
        $rubric = $submission->assessment->rubric->rubric_data ?? [];

        // 3. AI Analysis
        $results = $this->aiProvider->analyzeText($fullText, $rubric);

        // 4. Save Scores
        $totalObtained = 0;
        foreach ($results as $qNum => $data) {
            QuestionScore::create([
                'submission_id' => $submission->id,
                'question_number' => $qNum,
                'marks_awarded' => $data['marks'],
                'ai_explanation' => $data['explanation'],
                'confidence_level' => $data['confidence'],
            ]);
            $totalObtained += $data['marks'];
        }

        $submission->update([
            'obtained_marks' => $totalObtained,
            'status' => 'graded'
        ]);
    }
}
