<?php

namespace App\Repositories\Contracts;

use App\Models\Vote;
use Illuminate\Support\Collection;

interface VoteRepositoryInterface
{
    public function hasUserVoted(int $pollId, int $userId): bool;

    public function hasIpVoted(int $pollId, string $ip): bool;

    public function cast(int $pollId, int $optionId, ?int $userId, string $ip): Vote;

    public function getResultsForPoll(int $pollId): Collection;
}
