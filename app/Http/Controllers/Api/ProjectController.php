<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\Request;
use App\Http\Resources\ProjectResource;
use App\Services\ProjectService;
use OpenApi\Attributes as OA;

class ProjectController extends Controller
{
    protected ProjectService $service;

    public function __construct(ProjectService $service)
    {
        $this->service = $service;
    }
    #[OA\Get(
        path: "/api/projects",
        summary: "List projects",
        tags: ["Projects"],
        security: [["sanctum" => []]],
        responses: [
            new OA\Response(response: 200, description: "Successful response")
        ]
    )]
    public function index(Request $request)
    {
        $q = $request->query('q');

        return ProjectResource::collection($this->service->list($q));
    }

    #[OA\Post(
        path: "/api/projects",
        summary: "Create project",
        tags: ["Projects"],
        security: [["sanctum" => []]],
        requestBody: new OA\RequestBody(
            content: new OA\MediaType(
                mediaType: "application/json",
                schema: new OA\Schema(properties: [
                    new OA\Property(property: "name", type: "string"),
                    new OA\Property(property: "description", type: "string"),
                    new OA\Property(property: "status", type: "string"),
                ])
            )
        ),
        responses: [
            new OA\Response(response: 201, description: "Project created")
        ]
    )]
    public function store(Request $request)
    {
        $user = $request->user();
        if (! $user->is_admin) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $data = $request->validate([
            'name' => 'required|string',
            'description' => 'nullable|string',
            'status' => 'in:active,archived',
        ]);

        $project = $this->service->create($data, $user);

        return response()->json([
            'message' => 'Project created',
            'data' => new ProjectResource($project),
        ], 201);
    }

    #[OA\Get(
        path: "/api/projects/{project}",
        summary: "Get project",
        tags: ["Projects"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(name: "project", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [
            new OA\Response(response: 200, description: "Project retrieved")
        ]
    )]
    public function show(Project $project)
    {
        $project = $this->service->show($project);
        return response()->json([
            'message' => 'Project retrieved',
            'data' => new ProjectResource($project),
        ]);
    }

    #[OA\Put(
        path: "/api/projects/{project}",
        summary: "Update project",
        tags: ["Projects"],
        security: [["sanctum" => []]],
        requestBody: new OA\RequestBody(
            content: new OA\MediaType(
                mediaType: "application/json",
                schema: new OA\Schema(properties: [
                    new OA\Property(property: "name", type: "string"),
                    new OA\Property(property: "description", type: "string"),
                    new OA\Property(property: "status", type: "string"),
                ])
            )
        ),
        parameters: [
            new OA\Parameter(name: "project", in: "path", required: true, schema: new OA\Schema(type: "integer")),
        ],
        responses: [
            new OA\Response(response: 200, description: "Project updated")
        ]
    )]
    public function update(Request $request, Project $project)
    {
        $user = $request->user();
        if (! $user->is_admin) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $data = $request->validate([
            'name' => 'required|string',
            'description' => 'nullable|string',
            'status' => 'in:active,archived',
        ]);

        $project = $this->service->update($project, $data);

        return response()->json([
            'message' => 'Project updated',
            'data' => new ProjectResource($project),
        ]);
    }

}
