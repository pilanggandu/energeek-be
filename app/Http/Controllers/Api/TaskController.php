<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;
use App\Http\Resources\TaskResource;
use App\Services\TaskService;
use OpenApi\Attributes as OA;

class TaskController extends Controller
{
    protected TaskService $service;

    public function __construct(TaskService $service)
    {
        $this->service = $service;
    }

    
    #[OA\Get(
        path: "/api/tasks",
        summary: "List tasks",
        tags: ["Tasks"],
        security: [["sanctum" => []]],
        responses: [
            new OA\Response(response: 200, description: "Successful response")
        ]
    )]
    public function index(Request $request)
    {
        $q = $request->query('q');

        return TaskResource::collection($this->service->list($q));
    }

    #[OA\Get(
        path: "/api/projects/{project}/tasks",
        summary: "List tasks for project",
        tags: ["Tasks"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(name: "project", in: "path", required: true, schema: new OA\Schema(type: "integer"))
        ],
        responses: [
            new OA\Response(response: 200, description: "Successful response")
        ]
    )]
    public function indexForProject(Request $request, Project $project)
    {
        $q = $request->query('q');
        return TaskResource::collection($this->service->listForProject($project, $q));
    }

    #[OA\Post(
        path: "/api/projects/{project}/tasks",
        summary: "Create task in project",
        tags: ["Tasks"],
        security: [["sanctum" => []]],
        requestBody: new OA\RequestBody(
            content: new OA\MediaType(
                mediaType: "application/json",
                schema: new OA\Schema(properties: [
                    new OA\Property(property: "title", type: "string"),
                    new OA\Property(property: "description", type: "string"),
                    new OA\Property(property: "category_id", type: "integer"),
                    new OA\Property(property: "due_date", type: "string", format: "date"),
                ])
            )
        ),
        parameters: [
            new OA\Parameter(name: "project", in: "path", required: true, schema: new OA\Schema(type: "integer")),
        ],
        responses: [
            new OA\Response(response: 201, description: "Task created")
        ]
    )]

    public function store(Request $request, Project $project)
    {
        $user = $request->user();

        $data = $request->validate([
            'title' => 'required|string',
            'description' => 'nullable|string',
            'category_id' => 'nullable|exists:categories,id',
            'due_date' => 'nullable|date',
        ]);

        $data['created_by'] = $user->id;

        $task = $this->service->create($project, $data, $user);

        return response()->json([
            'message' => 'Task created',
            'data' => new TaskResource($task->load(['category','creator'])),
        ], 201);
    }

    #[OA\Put(
        path: "/api/tasks/{task}",
        summary: "Update task",
        tags: ["Tasks"],
        security: [["sanctum" => []]],
        requestBody: new OA\RequestBody(
            content: new OA\MediaType(
                mediaType: "application/json",
                schema: new OA\Schema(properties: [
                    new OA\Property(property: "title", type: "string"),
                    new OA\Property(property: "description", type: "string"),
                    new OA\Property(property: "category_id", type: "integer"),
                    new OA\Property(property: "due_date", type: "string", format: "date"),
                ])
            )
        ),
        parameters: [
            new OA\Parameter(name: "task", in: "path", required: true, schema: new OA\Schema(type: "integer")),
        ],
        responses: [
            new OA\Response(response: 200, description: "Task updated")
        ]
    )]
    public function update(Request $request, Task $task)
    {
        $user = $request->user();

        $data = $request->validate([
            'title' => 'sometimes|required|string',
            'description' => 'nullable|string',
            'category_id' => 'nullable|exists:categories,id',
            'due_date' => 'nullable|date',
        ]);

        $task = $this->service->update($task, $data);

        return response()->json([
            'message' => 'Task updated',
            'data' => new TaskResource($task->load(['category','creator'])),
        ]);
    }

    #[OA\Delete(
        path: "/api/tasks/{task}",
        summary: "Delete task",
        tags: ["Tasks"],
        security: [["sanctum" => []]],
        parameters: [
            new OA\Parameter(name: "task", in: "path", required: true, schema: new OA\Schema(type: "integer")),
        ],
        responses: [
            new OA\Response(response: 200, description: "Task deleted")
        ]
    )]
    public function destroy(Request $request, Task $task)
    {
        $user = $request->user();

        $this->service->delete($task, $user);

        return response()->json(['message' => 'Task deleted']);
    }
}
