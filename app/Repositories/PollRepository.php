<?php

namespace App\Repositories;

use App\Models\Poll;
use App\Repositories\Contracts\PollRepositoryInterface;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class PollRepository implements PollRepositoryInterface
{
    public function paginateLatest(int $perPage = 10): LengthAwarePaginator
    {
        return Poll::with(['category', 'options'])
            ->withCount('votes')
            ->latest()
            ->paginate($perPage);
    }

    public function getActivePolls(int $perPage = 10): LengthAwarePaginator
    {
        return Poll::with(['category', 'options'])
            ->withCount('votes')
            ->where('is_closed', false)
            ->where(fn ($q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()))
            ->latest()
            ->paginate($perPage);
    }

    public function getByCategory(int $categoryId): Collection
    {
        return Poll::with('category')
            ->withCount('votes')
            ->where('category_id', $categoryId)
            ->latest()
            ->get();
    }

    public function getByUser(int $userId): Collection
    {
        return Poll::with(['category', 'options'])
            ->withCount('votes')
            ->where('user_id', $userId)
            ->latest()
            ->get();
    }

    public function findByPublicId(string $publicId): ?Poll
    {
        return Poll::with('options')->where('public_id', $publicId)->first();
    }

    public function create(array $data): Poll
    {
        return Poll::create($data);
    }

    public function addOptions(Poll $poll, array $options): void
    {
        foreach ($options as $text) {
            $poll->options()->create(['text' => $text]);
        }
    }

    public function close(int $pollId, int $userId): bool
    {
        return (bool) Poll::where('id', $pollId)
            ->where('user_id', $userId)
            ->update(['is_closed' => true]);
    }
}
