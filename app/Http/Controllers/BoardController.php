<?php

namespace App\Http\Controllers;

use App\Http\Requests\BoardRequest;
use App\Http\Resources\AccessBoardResource;
use App\Http\Resources\BoardIndexResource;
use App\Http\Resources\BoardStoreResource;
use App\Models\Board;
use App\Models\BoardAccess;
use App\Models\BoardLike;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class BoardController extends Controller
{
    /**
     * List public boards
     *
     * @return JsonResponse
     */
    public function index(): JsonResponse
    {
        $user = auth('sanctum')->user();
        $userId = $user?->id;

        $boards = Board::byClient()
            ->where('is_public', true)
            ->with('user')
            ->withCount('boardLikes')
            ->get()
            ->map(function ($board) use ($userId) {
                $isLiked = $userId
                    ? $board->boardLikes()->where('user_id', $userId)->where('is_liked', true)->exists()
                    : false;

                return [
                    'id' => $board->id,
                    'user_name' => $board->user->name ?? 'Неизвестный',
                    'name' => $board->name,
                    'description' => $board->description,
                    'is_public' => $board->is_public,
                    'hash' => $board->link_board,
                    'like_count' => $board->board_likes_count,
                    'is_liked' => $isLiked,
                    'created_at' => Carbon::parse($board->created_at)->format('d.m.Y')
                ];
            });

        return response()->json([
            'data' => $boards,
        ]);
    }

    /**
     * Create board
     *
     * @param BoardRequest $request
     * @return JsonResponse
     */
    public function store(BoardRequest $request): JsonResponse
    {
        $board = Board::query()->create([
            'user_id' => auth()->id(),
                'client' => getClientName()
            ] + $request->validated()
        );

        if ($board->is_public) {
            $board->link_board = Str::random(30);
            $board->save();
        }

        return response()->json([
            'message' => 'Board created',
            'data' => BoardStoreResource::make($board)

        ]);
    }

    /**
     * Providing access to the boards
     *
     * @param Request $request
     * @param Board $board
     * @return JsonResponse
     */
    public function boardAccessStore(Request $request, Board $board): JsonResponse
    {
        $user = User::query()->where('email', $request->input('email'))->first();

        if (!$user) {
            return response()->json(['message' => 'User not found'], 404);
        }

        if ($board->user_id !== auth()->id()) {
            return response()->json([
                'message' => 'Forbidden for you'
            ], 403);
        }

        $existingBoard = Board::query()
            ->where('id', $board->id)->where('user_id', auth()->id())->first();
        if (!$existingBoard) {
            return response()->json([
                'message' => 'Forbidden for you'
            ], 403);
        }

        $existingAccess = BoardAccess::byClient()
            ->where('board_id', $board->id)
            ->where('user_access_id', $user->id)
            ->first();

        if ($existingAccess) {
            return response()->json(['message' => 'User already has access'], 401);
        }

        BoardAccess::create([
            'client' => getClientName(),
            'board_id' => $board->id,
            'user_id' => auth()->id(),
            'user_access_id' => $user->id
        ]);

        return response()->json(['message' => 'Board access granted']);
    }

    /**
     * List of boards with the right to edit
     *
     * @return JsonResponse
     */
    public function boardAccess(): JsonResponse
    {
        $userId = auth()->id();

        if (!$userId) {
            return response()->json(['data' => []]);
        }

        $accesses = BoardAccess::byClient()
            ->where('user_access_id', $userId)
            ->with([
                'board' => function ($query) use ($userId) {
                    $query
                        ->withCount('boardLikes')
                        ->with(['boardLikes' => function ($q) use ($userId) {
                            $q->where('user_id', $userId)
                                ->where('is_liked', true);
                        }])
                        ->with('user:id,name');
                }
            ])
            ->get();

        return response()->json([
            'data' => $accesses->map(function ($access) {
                $board = $access->board;

                return [
                    'id' => $board->id,
                    'user_name' => $board->user->name,
                    'name' => $board->name,
                    'description' => $board->description,
                    'is_public' => $board->is_public,
                    'hash' => $board->link_board,
                    'like_count' => $board->board_likes_count,
                    'is_liked' => $board->boardLikes->isNotEmpty(),
                    'created_at' => \Carbon\Carbon::parse($board->created_at)->format('d.m.Y'),
                ];
            }),
        ]);
    }

    /**
     * List boards user
     *
     * @return JsonResponse
     */
    public function boards(): JsonResponse
    {
        $user = auth()->user();

        if (!$user) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $userId = $user->id;

        $boards = $user->boards()
            ->where('client', getClientName())
            ->withCount('boardLikes')
            ->with(['user:id,name', 'boardLikes' => function ($query) use ($userId) {
                $query->where('user_id', $userId)->where('is_liked', true);
            }])
            ->get()
            ->map(function ($board) {
                return [
                    'id' => $board->id,
                    'user_name' => $board->user->name,
                    'name' => $board->name,
                    'description' => $board->description,
                    'is_public' => $board->is_public,
                    'hash' => $board->link_board,
                    'like_count' => $board->board_likes_count,
                    'is_liked' => $board->boardLikes->isNotEmpty(),
                    'created_at' => Carbon::parse($board->created_at)->format('d.m.Y')
                ];
            });

        return response()->json(['data' => $boards]);
    }

    /**
     * Access board by hash
     *
     * @param string $hash
     * @return JsonResponse
     */
    public function hashLink(string $hash): JsonResponse
    {
        $board = Board::byClient()
            ->where('link_board', $hash)
            ->first();

        if (!$board) {
            return response()->json(['message' => 'Board not found'], 404);
        }

        return response()->json([
            'data' => [
                'id'=>$board->id,
                'name'=>$board->name,
                'description'=>$board->description,
                'public'=>$board->is_public,
                'hash'=> $board->link_board,
                'user_name'=>$board->user->name,
            ]
        ]);
    }

    /**
     * Like board
     *
     * @param Board $board
     * @return JsonResponse
     */
    public function like(Board $board): JsonResponse
    {
        $userId = auth()->id();

        $like = BoardLike::firstOrNew([
            'client' => getClientName(),
            'board_id' => $board->id,
            'user_id' => $userId
        ]);

        $like->is_liked = true;
        $like->save();

        return response()->json([
            'message' => 'Liked',
            'likes_count' => $board->boardLikes()->where('is_liked', true)->count(),
            'is_liked' => true
        ]);
    }

    /**
     * Dislike board
     *
     * @param Board $board
     * @return JsonResponse
     */
    public function dislike(Board $board): JsonResponse
    {
        $userId = auth()->id();

        $like = BoardLike::where([
            'client' => getClientName(),
            'board_id' => $board->id,
            'user_id' => $userId
        ])->first();

        if ($like) {
            $like->delete();
        }

        return response()->json([
            'message' => 'Disliked'
        ]);
    }

    /**
     * @param Board $board
     * @return JsonResponse|Response
     */
    public function destroy(Board $board)
    {
        if (auth()->id() !== $board->user_id) {
            return response()->json([
                'message' => 'Forbidden for you'
            ], 403);
        }

        $board->delete();
        return response()->noContent();
    }

    public function favoriteBoards(): JsonResponse
    {
        $user = auth()->user();
        $favorites = BoardLike::query()
            ->where('user_id', $user->id)
            ->with(['board.user'])
            ->get();

        $filteredFavorites = $favorites->map(function ($favorite) use ($user) {
            $board = $favorite->board;

            if (!$board) {
                return null;
            }

            $isOwner = $board->user_id === $user->id;

            $hasGrantedAccess = BoardAccess::byClient()
                ->where('board_id', $board->id)
                ->where('user_access_id', $user->id)
                ->exists();

            $isAccessible = $isOwner || $board->is_public || $hasGrantedAccess;
            if (!$isAccessible) {
                return null;
            }

            $canEdit = $isOwner || $hasGrantedAccess;

            return [
                'id' => $favorite->id,
                'board' => [
                    'id' => $board->id,
                    'name' => $board->name,
                    'description' => $board->description,
                    'is_public' => $board->is_public,
                    'like_count' => $board->boardLikes()->count(),
                    'created_at' => $board->created_at->format('Y-m-d'),
                    'can_edit' => $canEdit,
                    'user' => [
                        'name' => $board->user->name ?? 'Неизвестный'
                    ]
                ]
            ];
        })->filter()->values();

        return response()->json(['data' => $filteredFavorites]);
    }

//    public function favoriteBoards()
//    {
//        $favorites = BoardLike::with(['board.user'])
//            ->where('user_id', auth()->id())
//            ->get()
//            ->map(function ($favorite) {
//                $board = $favorite->board->toArray();
//
//                $board['created_at'] = Carbon::parse($board['created_at'])->format('d.m.Y');
//                $board['user_name'] = $favorite->board->user->name;
//
//                $favorite->board = $board;
//
//                return $favorite;
//            });
//
//        return response()->json([
//            'data' => $favorites,
//        ]);
//    }

    public function update(BoardRequest $request, Board $board): JsonResponse
    {
        if (auth()->id() !== $board->user_id) {
            return response()->json([
                'message' => 'Forbidden for you'
            ], 403);
        }

        $board->update($request->validated());
        return response()->json([
            'data' => $board,
        ]);
    }

    public function getBoardUsersAccess(Board $board): JsonResponse
    {
        if ($board->user_id !== auth()->id()) {
            return response()->json(['message' => 'Forbidden for you'], 403);
        }

        $accesses = BoardAccess::byClient()
            ->where('board_id', $board->id)
            ->get()
            ->map(function ($access) {
                $accessedUser = User::query()->find($access->user_access_id);
                return [
                    'id' => $access->id,
                    'user_id' => $accessedUser->id ?? null,
                    'name' => $accessedUser->name ?? 'Неизвестный',
                    'email' => $accessedUser->email ?? ''
                ];
            });

        return response()->json(['data' => $accesses]);
    }

    public function boardAccessDestroy(Board $board, $accessId): JsonResponse
    {
        if ($board->user_id !== auth()->id()) {
            return response()->json(['message' => 'Forbidden for you'], 403);
        }

        $access = BoardAccess::byClient()
            ->where('board_id', $board->id)
            ->where('id', $accessId)
            ->first();

        if (!$access) {
            return response()->json(['message' => 'Access record not found'], 404);
        }

        $access->delete();

        return response()->json(['message' => 'Access revoked successfully']);
    }
}
