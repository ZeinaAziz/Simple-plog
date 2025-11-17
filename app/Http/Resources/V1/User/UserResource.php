<?php

namespace App\Http\Resources\V1\User;

use Illuminate\Http\Request;
use App\Http\Resources\Issue\IssueResource;
use App\Http\Resources\Comment\CommentResource;
use App\Http\Resources\Project\ProjectResource;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'              => $this->id,
            'name'            => $this->name,
            'email'           => $this->email,
            'created_at'      => $this->created_at->toIso8601String(),


            'comments'        => CommentResource::collection($this->whenLoaded('comments')),
            'projects'        => ProjectResource::collection($this->whenLoaded('projects')),
            'created_issues'  => IssueResource::collection($this->whenLoaded('createdIssues')),
            'assigned_issues' => IssueResource::collection($this->whenLoaded('assignedIssues')),
            'closed_issues'   => IssueResource::collection($this->whenLoaded('closedIssues')),
        ];
    }
}
