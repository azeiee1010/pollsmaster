<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePollRequest;
use App\Models\Vote;
use App\Repositories\Contracts\PollRepositoryInterface;
use App\Services\PollService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PollController extends Controller
{
    public function __construct(
        private PollRepositoryInterface $polls,
        private PollService $pollService,
    ) {}

    public function index(): JsonResponse
    {
        return response()->json($this->polls->paginateLatest());
    }

    public function active(): JsonResponse
    {
        return response()->json($this->polls->getActivePolls());
    }

    public function store(StorePollRequest $request): JsonResponse
    {
        try {
            DB::beginTransaction();
            $poll = $this->pollService->create($request->validated(), $request->user()->id);
            DB::commit();

            return response()->json(['message' => 'Poll created successfully', 'poll' => $poll], 201);
        } catch (\Throwable $e) {
            DB::rollBack();
            return response()->json(['error' => 'Failed to create poll. Please try again.'], 500);
        }
    }

    public function show(string $id): JsonResponse
    {
        $poll = $this->polls->paginateLatest()->getCollection()->firstWhere('id', $id);

        return response()->json($poll ?? response()->json(['error' => 'Not found'], 404));
    }

    public function publicPoll(string $publicId): JsonResponse
    {
        $poll = $this->polls->findByPublicId($publicId);

        if (! $poll) {
            return response()->json(['error' => 'Poll not found.'], 404);
        }

        $hasVoted = Vote::where('poll_id', $poll->id)
            ->where(function ($q) {
                $userId = auth('sanctum')->id();
                if ($userId) {
                    $q->where('user_id', $userId);
                } else {
                    $q->where('voter_ip', request()->ip());
                }
            })
            ->exists();

        return response()->json([
            'poll'      => $poll->only(['id', 'question', 'description', 'is_closed', 'expires_at', 'public_id', 'created_at']),
            'options'   => $poll->options->map(fn ($o) => ['id' => $o->id, 'text' => $o->text, 'votes_count' => $o->votes_count]),
            'has_voted' => $hasVoted,
            'is_expired'=> $poll->expires_at?->isPast() ?? false,
        ]);
    }

    public function results(string $publicId): JsonResponse
    {
        $poll = $this->polls->findByPublicId($publicId);

        if (! $poll) {
            return response()->json(['error' => 'Poll not found.'], 404);
        }

        $total = $poll->options->sum('votes_count');

        return response()->json([
            'poll'    => ['id' => $poll->id, 'question' => $poll->question],
            'total'   => $total,
            'results' => $poll->options->map(fn ($o) => [
                'option'     => $o->text,
                'votes'      => $o->votes_count,
                'percentage' => $total > 0 ? round(($o->votes_count / $total) * 100, 1) : 0,
            ]),
        ]);
    }

    public function closePoll(int $id): JsonResponse
    {
        $closed = $this->polls->close($id, auth()->id());

        return $closed
            ? response()->json(['message' => 'Poll closed successfully.'])
            : response()->json(['error' => 'Poll not found or unauthorized.'], 403);
    }

    public function getByCategory(int $id): JsonResponse
    {
        return response()->json($this->polls->getByCategory($id));
    }

    public function getByUser(): JsonResponse
    {
        return response()->json($this->polls->getByUser(auth()->id()));
    }
}
