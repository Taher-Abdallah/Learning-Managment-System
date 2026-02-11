<?php

namespace App\Livewire\Traits;

use Illuminate\Validation\ValidationException;

trait HandlesWizardNavigation
{
    public int $step = 1;

    protected array $stepFields = [
        1 => ['title', 'slug', 'price', 'description', 'seo_description', 'demo_video_storage', 'demo_video_source', 'thumbnail'],
        2 => ['duration', 'category_id', 'level_id', 'language_id'],
        4 => ['status', 'message_for_reviewer'],
    ];

    public function nextStep(): void
    {
        $this->validateCurrentStep();
        $this->saveCurrentStep();
        $this->step++;
    }

    public function backStep(): void
    {
        if ($this->step > 1) {
            $this->step--;
            $this->dispatch('sync-tabs', step: $this->step);
        }
    }

    protected function goToStepWithError($errors): void
    {
        $fields = array_keys($errors->toArray());

        foreach ($this->stepFields as $step => $stepFieldList) {
            if (array_intersect($fields, $stepFieldList)) {
                $this->step = $step;
                return;
            }
        }
    }

    // abstract protected function validateCurrentStep(): void;
    // abstract protected function saveCurrentStep(): void;
}
