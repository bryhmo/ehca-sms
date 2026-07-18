<?php

namespace App\Services;

use App\Models\AssessmentConfiguration;
use Illuminate\Support\Collection;

class AssessmentConfigurationService
{
    /**
     * Create or update assessment configuration for a subject.
     */
    public function configureAssessment(array $data): AssessmentConfiguration
    {
        // Validate total weight equals 100
        $this->validateWeights($data);

        // Check if configuration already exists
        $existing = AssessmentConfiguration::where('subject_id', $data['subject_id'])
            ->where('academic_session_id', $data['academic_session_id'])
            ->where('term_id', $data['term_id'])
            ->first();

        if ($existing) {
            $existing->update($data);
            return $existing->fresh();
        }

        return AssessmentConfiguration::create($data);
    }

    /**
     * Update assessment configuration.
     */
    public function updateConfiguration(AssessmentConfiguration $configuration, array $data): AssessmentConfiguration
    {
        $this->validateWeights($data);
        $configuration->update($data);
        return $configuration->fresh();
    }

    /**
     * Delete assessment configuration.
     */
    public function deleteConfiguration(AssessmentConfiguration $configuration): bool
    {
        return $configuration->delete();
    }

    /**
     * Get configuration for a subject in a specific term.
     */
    public function getConfiguration(string $subjectId, string $sessionId, string $termId): ?AssessmentConfiguration
    {
        return AssessmentConfiguration::where('subject_id', $subjectId)
            ->where('academic_session_id', $sessionId)
            ->where('term_id', $termId)
            ->first();
    }

    /**
     * Get all configurations for a term.
     */
    public function getTermConfigurations(string $sessionId, string $termId): Collection
    {
        return AssessmentConfiguration::where('academic_session_id', $sessionId)
            ->where('term_id', $termId)
            ->with(['subject', 'configuredBy'])
            ->get();
    }

    /**
     * Validate that assessment weights sum to 100.
     *
     * @throws \InvalidArgumentException
     */
    public function validateWeights(array $data): void
    {
        $total = ($data['assignment_weight'] ?? 0)
            + ($data['class_test_weight'] ?? 0)
            + ($data['project_weight'] ?? 0)
            + ($data['mid_term_weight'] ?? 0)
            + ($data['examination_weight'] ?? 0);

        if ($total !== 100) {
            throw new \InvalidArgumentException(
                "Total assessment weight must equal 100%. Current total: {$total}%"
            );
        }

        // Validate individual weights are non-negative
        foreach (['assignment_weight', 'class_test_weight', 'project_weight', 'mid_term_weight', 'examination_weight'] as $field) {
            if (isset($data[$field]) && $data[$field] < 0) {
                throw new \InvalidArgumentException(
                    "Assessment weight cannot be negative: {$field}"
                );
            }
        }
    }

    /**
     * Get default assessment weights.
     */
    public function getDefaultWeights(): array
    {
        return [
            'assignment_weight' => 10,
            'class_test_weight' => 10,
            'project_weight' => 10,
            'mid_term_weight' => 10,
            'examination_weight' => 60,
        ];
    }

    /**
     * Check if duplicate configuration exists.
     */
    public function hasDuplicateConfiguration(string $subjectId, string $sessionId, string $termId, ?string $excludeId = null): bool
    {
        $query = AssessmentConfiguration::where('subject_id', $subjectId)
            ->where('academic_session_id', $sessionId)
            ->where('term_id', $termId);

        if ($excludeId) {
            $query->where('id', '!=', $excludeId);
        }

        return $query->exists();
    }
}
