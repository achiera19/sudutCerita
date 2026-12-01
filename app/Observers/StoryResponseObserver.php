<?php

namespace App\Observers;

use App\Models\StoryResponse;
use App\Models\User;

class StoryResponseObserver
{
    /**
     * When a counselor sends a reply and the story is still 'pending',
     * automatically update story status to 'in_review'.
     */
    public function created(StoryResponse $response): void
    {
        $sender = User::find($response->sender_id);

        if ($sender && $sender->isCounselor()) {
            $story = $response->story;

            if ($story && $story->status === 'pending') {
                $story->update(['status' => 'in_review']);
            }
        }
    }
}
