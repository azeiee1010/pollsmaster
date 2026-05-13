<?php

namespace App\Services;

use App\Models\Poll;
use App\Repositories\Contracts\VoteRepositoryInterface;
use Illuminate\Http\Request;

class VoteService
{
    public function __construct(private VoteRepositoryInterface $votes) {}

    public function cast(Poll $poll, int $optionId, Request $request): array
    {
        $userId = $request->user()?->id;
        $ip     = $request->ip();

        // Authenticated user: check by user ID (device-independent)
        if ($userId && $this->votes->hasUserVoted($poll->id, $userId)) {
            return ['already_voted' => true, 'reason' => 'You have already voted in this poll.'];
        }

        // Guest: check by IP
        if (!$userId && $this->votes->hasIpVoted($poll->id, $ip)) {
            return ['already_voted' => true, 'reason' => 'You have already voted in this poll from this device.'];
        }

        if ($poll->is_closed) {
            return ['error' => 'This poll is closed.'];
        }

        if ($poll->expires_at && $poll->expires_at->isPast()) {
            return ['error' => 'This poll has expired.'];
        }

        $this->votes->cast($poll->id, $optionId, $userId, $ip);

        return [
            'success' => true,
            'results' => $this->votes->getResultsForPoll($poll->id),
        ];
    }
}
