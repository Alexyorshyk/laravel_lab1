<?php
namespace App\Http\Controllers;
use App\Http\Requests\StoreCommentRequest;
use App\Http\Resources\CommentResource;
use App\Models\{Comment,Task};
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
class CommentController extends Controller {
 public function index(Task $task): AnonymousResourceCollection { return CommentResource::collection($task->comments()->with('user')->paginate(10)); }
 public function store(StoreCommentRequest $request, Task $task): CommentResource { return new CommentResource($task->comments()->create($request->validated())->load('user')); }
 public function show(Comment $comment): CommentResource { return new CommentResource($comment->load(['user','task'])); }
 public function update(StoreCommentRequest $request, Comment $comment): CommentResource { $comment->update($request->validated()); return new CommentResource($comment->fresh()->load('user')); }
 public function destroy(Comment $comment): Response { $comment->delete(); return response()->noContent(); }
}
