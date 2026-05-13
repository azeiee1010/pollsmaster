<?php

namespace App\Repositories;

use App\Models\Option;
use App\Models\Vote;
use App\Repositories\Contracts\VoteRepositoryInterface;
use Illuminate\Support\Collection;

class VoteRepository implements VoteRepositoryInterface
{
    public function hasUserVoted(int $pollId, int $userId): bool
    {
        return Vote::where('poll_id', $pollId)
            ->where('user_id', $userId)
            ->exists();
    }

    public function hasIpVoted(int $pollId, string $ip): bool
    {
        return Vote::where('poll_id', $pollId)
            ->where('voter_ip', $ip)
            ->exists();
    }

    public function cast(int $pollId, int $optionId, ?int $userId, string $ip): Vote
    {
        $vote = Vote::create([
            'poll_id'   => $pollId,
            'option_id' => $optionId,
            'user_id'   => $userId,
            'voter_ip'  => $ip,
        ]);

        Option::where('id', $optionId)->increment('votes_count');

        return $vote;
    }

    public function getResultsForPoll(int $pollId): Collection
    {
        return Option::where('poll_id', $pollId)
            ->orderByDesc('votes_count')
            ->get(['id', 'text', 'votes_count']);
    }
}
