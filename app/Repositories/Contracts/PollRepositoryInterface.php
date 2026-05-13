<?php

namespace App\Repositories\Contracts;

use App\Models\Poll;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

interface PollRepositoryInterface
{
    public function paginateLatest(int $perPage = 10): LengthAwarePaginator;

    public function getActivePolls(int $perPage = 10): LengthAwarePaginator;

    public function getByCategory(int $categoryId): Collection;

    public function getByUser(int $userId): Collection;

    public function findByPublicId(string $publicId): ?Poll;

    public function create(array $data): Poll;

    public function addOptions(Poll $poll, array $options): void;

    public function close(int $pollId, int $userId): bool;
}
