<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\VoteRequest;
use App\Models\Option;
use App\Repositories\Contracts\PollRepositoryInterface;
use App\Services\VoteService;
use Illuminate\Http\JsonResponse;

class VoteController extends Controller
{
    public function __construct(
        private PollRepositoryInterface $polls,
        private VoteService $voteService,
    ) {}

    public function vote(VoteRequest $request, string $publicId): JsonResponse
    {
        $poll = $this->polls->findByPublicId($publicId);

        if (! $poll) {
            return response()->json(['error' => 'Poll not found.'], 404);
        }

        $option = Option::where('id', $request->option_id)
            ->where('poll_id', $poll->id)
            ->first();

        if (! $option) {
            return response()->json(['error' => 'Invalid option for this poll.'], 422);
        }

        $result = $this->voteService->cast($poll, $request->option_id, $request);

        if (isset($result['already_voted'])) {
            return response()->json(['error' => $result['reason']], 409);
        }

        if (isset($result['error'])) {
            return response()->json(['error' => $result['error']], 403);
        }

        return response()->json([
            'message' => 'Vote submitted successfully.',
            'results' => $result['results'],
        ], 201);
    }
}
