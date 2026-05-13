<?php

namespace App\Services;

use App\Models\Poll;
use App\Repositories\Contracts\PollRepositoryInterface;
use Illuminate\Support\Str;

class PollService
{
    public function __construct(private PollRepositoryInterface $polls) {}

    public function create(array $validated, int $userId): Poll
    {
        $poll = $this->polls->create([
            'user_id'      => $userId,
            'category_id'  => $validated['category_id'] ?? null,
            'question'     => $validated['question'],
            'description'  => $validated['description'] ?? null,
            'is_anonymous' => $validated['is_anonymous'] ?? true,
            'expires_at'   => $validated['expires_at'] ?? now()->addDays(7),
            'public_id'    => Str::uuid()->toString(),
        ]);

        $this->polls->addOptions($poll, $validated['options']);

        return $poll->load('options');
    }
}
