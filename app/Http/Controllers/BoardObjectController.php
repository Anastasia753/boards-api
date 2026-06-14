<?php

namespace App\Http\Controllers;

use App\Http\Requests\BoardObjectRequest;
use App\Http\Resources\ObjectResource;
use App\Models\Board;
use App\Models\BoardObject;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BoardObjectController extends Controller
{
    /**
     * List objects in board
     *
     * @param $boardId
     * @return JsonResponse
     */
    public function index($boardId)
    {
        $board = Board::forClient()->findOrFail($boardId);
        if ($board->is_public) {
            return response()->json(
                ObjectResource::collection($board->objects)
            );
        }

        $user = auth('sanctum')->user();

        if (!$user) {
            return response()->json(['message' => 'Forbidden for you'], 403);
        }

        $hasAccess = $board->user_id === $user->id ||
            $board->invitedUsers()->where('user_access_id', $user->id)->exists();

        if (!$hasAccess) {
            return response()->json(['message' => 'Forbidden for you'], 403);
        }

        return response()->json(
            ObjectResource::collection($board->objects)
        );
    }

    /**
     * Create object in board
     *
     * @param Board $board
     * @param BoardObjectRequest $request
     * @return JsonResponse
     */
    public function store(Board $board, BoardObjectRequest $request)
    {
        $data = $request->validated();

        $defaultColors = [
            'rect' => '#0dcaf0',
            'circle' => '#dc3545',
            'line' => '#333333',
            'text' => '#000000',
            'pencil' => '#000000',
        ];

        $data['color'] = $request->input('color', $defaultColors[$data['type']] ?? '#000');

        if ($data['type'] === 'pencil') {
            $data['path'] = $request->input('path');
//            $data['color'] = $request->input('color', '#000');
            $data['stroke_width'] = $request->input('stroke_width', 2);
        }

        if ($request->hasFile('image') && $request->input('type') === 'image') {
            $path = $request->file('image')->store('images', 'public');
            $data['image_url'] = $path;
        }

        $object = $board->objects()->create(array_merge($data, [
            'client' => getClientName(),
            'user_id' => auth()->id(),
        ]));

        return response()->json([
            'message' => 'Object created',
            'object'  => ObjectResource::make($object),
        ], 201);
    }

    /**
     * Edit object in board
     *
     * @param Request $request
     * @param Board $board
     * @param BoardObject $object
     * @return JsonResponse
     */
    public function update(Request $request, Board $board, BoardObject $object)
    {
        $user = auth('sanctum')->user();

        if (!$user) {
            return response()->json(['message' => 'Forbidden for you'], 403);
        }

        $board = Board::query()->where([
            'client' => getClientName(),
        ])->first();

        if (!$board) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $data = $request->only(['x', 'y', 'width', 'height', 'rotation', 'text', 'image_url', 'path', 'color', 'stroke_width']);
        $object->update($data);

        return response()->json(new ObjectResource($object));
    }

    public function destroy($board, $object)
    {
        $obj = BoardObject::findOrFail($object);

        $objectId = $obj->id;
        $obj->delete();

        return response()->json([
            'message' => 'Объект удалён',
            'id' => $objectId
        ]);
    }
}
