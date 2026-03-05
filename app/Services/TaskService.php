<?php

namespace App\Services;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class TaskService
{
    public function list(?string $q): LengthAwarePaginator
    {
        $query = Task::with(['project', 'category', 'creator']);
        if ($q) {
            $query->where('title', 'like', "%{$q}%");
        }

        return $query->orderBy('created_at', 'desc')->paginate(20);
    }

    public function listForProject(Project $project, ?string $q): LengthAwarePaginator
    {
        $query = $project->tasks()->with(['category', 'creator']);
        if ($q) {
            $query->where('title', 'like', "%{$q}%");
        }

        // Avoid ordering by `position` column which may not exist in all databases.
        // Use `category_id` then `created_at` as a safe, deterministic ordering.
        return $query->orderBy('category_id')->orderBy('created_at', 'desc')->paginate(50);
    }

    public function create(Project $project, array $data, $user): Task
    {
        $data['created_by'] = $user->id;
        return $project->tasks()->create($data);
    }

    public function update(Task $task, array $data): Task
    {
        $task->update($data);
        return $task;
    }

    public function delete(Task $task, $user): void
    {
        $task->deleted_by = $user->id;
        $task->save();
        $task->delete();
    }
}
