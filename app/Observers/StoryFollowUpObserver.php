<?php

namespace App\Observers;

use App\Models\StoryFollowUp;

class StoryFollowUpObserver
{
    /**
     * When a follow-up status changes to 'completed',
     * automatically resolve the related story.
     */
    public function updated(StoryFollowUp $followUp): void
    {
        if ($followUp->isDirty('status') && $followUp->status === 'completed') {
            $followUp->story()->update(['status' => 'resolved']);
        }
    }
}
