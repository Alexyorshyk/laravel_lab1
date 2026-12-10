<?php
namespace App\Http\Controllers;
use App\Http\Requests\{StoreProjectRequest,UpdateProjectRequest};
use App\Http\Resources\ProjectResource;
use App\Models\Project;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
class ProjectController extends Controller {
 public function index(): AnonymousResourceCollection { return ProjectResource::collection(Project::with('user')->paginate(10)); }
 public function store(StoreProjectRequest $request): ProjectResource { return new ProjectResource(Project::create($request->validated())->load('user')); }
 public function show(Project $project): ProjectResource { return new ProjectResource($project->load(['user','tasks'])); }
 public function update(UpdateProjectRequest $request, Project $project): ProjectResource { $project->update($request->validated()); return new ProjectResource($project->fresh()->load('user')); }
 public function destroy(Project $project): Response { $project->delete(); return response()->noContent(); }
}
