<?php

namespace App\Http\Controllers\Api\V1;
use App\Models\v1\Comment;
use Illuminate\Http\Request;
use App\Services\V1\CommentService;
use App\Http\Controllers\Controller;
use App\Http\Requests\V1\Comment\StoreCommentRequest;
use App\Http\Requests\V1\Comment\UpdateCommentRequest;
use App\Http\Resources\V1\Comment\CommentResource;
use App\Http\Resources\V1\Comment\CommentCollection;

class CommentController extends Controller
{
    protected $commentService;

    public function __construct(CommentService $commentService)
    {
        $this->commentService = $commentService;
    }

    public function index(Request $request)
    {
        $perPage = (int) $request->query('perPage', 10);
        $comments = $this->commentService->index($perPage);
        return parent::formatPaginatedData('Comments retrieved successfully',new CommentCollection($comments));
    }

    public function store(StoreCommentRequest $request)
    {
        $comment = $this->commentService->store($request->validated());
        return $this->successResponse('Comment created successfully',  new CommentResource($comment), 201);
    }

    /**
     * Display the specified resource.
     */
    public function show(Comment $comment)
    {
        return $this->successResponse('Comment retrieved successfully', new CommentResource($comment));
    }
    /*
     * Update the specified resource in storage.
     */
    public function update(UpdateCommentRequest $request, Comment $comment)
    {
        $comment = $this->commentService->update($request->validated(), $comment);
        return $this->successResponse('Comment updated successfully', new CommentResource($comment));
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy( Comment $comment)
    {
        $comment->delete();
        return $this->successResponse('Comment deleted successfully');
    }

    public function commentApproval(Comment $comment)
    {   
        $comment = $this->commentService->commentApproval($comment);
        return $this->successResponse('Comment approved successfully', new CommentResource($comment));
    }

    public function commentRegected(Comment $comment)
    {   
        $comment = $this->commentService->commentRegected($comment);
        return $this->successResponse('Comment regected successfully', new CommentResource($comment));
    }

    public function commentPending(Comment $comment)
    {   
        $comment = $this->commentService->commentRegected($comment);
        return $this->successResponse('Comment regected successfully', new CommentResource($comment));   
    }
}
