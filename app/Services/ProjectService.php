<?php

namespace App\Services;

use App\Models\Project;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ProjectService
{
    public function list(?string $q): LengthAwarePaginator
    {
        $query = Project::with('tasks');
        if ($q) {
            $query->where('name', 'like', "%{$q}%");
        }

        return $query->paginate(15);
    }

    public function create(array $data, $user): Project
    {
        $data['created_by'] = $user->id;
        return Project::create($data);
    }

    public function show(Project $project): Project
    {
        $project->load('tasks');
        return $project;
    }

    public function update(Project $project, array $data): Project
    {
        $project->update($data);
        return $project;
    }
}
