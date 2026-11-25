<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Task;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class TaskManager extends Component
{
    public $title = '';
    public $editingTaskId = null;
    public $editingTitle = '';

    // Go API properties
    public $goTaskTitle = '';
    public $goTasks = [];
    public $goApiError = '';
    public $goTaskSuccess = '';
   
    

    public function mount()
    {
        $this->loadGoTasks();
    }

    // Laravel Tasks

    public function addTask()
    {
        $this->validate([
            'title' => 'required|min:3|max:255',
        ]);

        Task::create([
            'title' => $this->title,
            'is_completed' => false,
        ]);

        $this->reset('title');
    }

    public function editTask($id)
    {
        $task = Task::findOrFail($id);

        $this->editingTaskId = $task->id;
        $this->editingTitle = $task->title;
    }

    public function updateTask()
    {
        $this->validate([
            'editingTitle' => 'required|min:3|max:255',
        ]);

        $task = Task::findOrFail($this->editingTaskId);

        $task->update([
            'title' => $this->editingTitle,
        ]);

        $this->reset('editingTaskId', 'editingTitle');
    }

    public function deleteTask($id)
    {
        Task::findOrFail($id)->delete();
    }

    public function toggleTask($id)
    {
        $task = Task::findOrFail($id);

        $task->update([
            'is_completed' => !$task->is_completed,
        ]);
    }

    // Go API Tasks

    public function loadGoTasks()
    {
        try {
            $response = Http::acceptJson()
                ->timeout(5)
                ->get(rtrim(config('services.go_api.url'), '/') . '/tasks');

            $response->throw();

            $this->goTasks = $response->json() ?? [];
            $this->goApiError = '';
        } catch (\Throwable $e) {
            Log::error('Go API request failed: ' . $e->getMessage());

            $this->goTasks = [];
            $this->goApiError = 'Unable to connect to Go API. Please try again.';
        }
    }

    public function addGoTask()
    {
        $this->validate([
            'goTaskTitle' => 'required|string|min:3|max:255',
        ]);

        try {
            Http::acceptJson()
                ->timeout(5)
                ->post(
                    rtrim(config('services.go_api.url'), '/') . '/tasks',
                    ['title' => $this->goTaskTitle]
                )
                ->throw();

            $this->reset('goTaskTitle');
            $this->resetValidation('goTaskTitle');

            $this->goTaskSuccess = 'Go task added successfully!';

            $this->loadGoTasks();
        } catch (\Throwable $e) {
            Log::error('Adding Go task failed: ' . $e->getMessage());

            $this->goApiError = 'Could not add task. Please check Go API.';
        }
    }

    public function deleteGoTask($id)
    {
        try {
            Http::acceptJson()
                ->timeout(5)
                ->delete(
                    rtrim(config('services.go_api.url'), '/') . '/tasks/' . $id
                )
                ->throw();

            $this->goTaskSuccess = 'Go task deleted successfully!';

            $this->loadGoTasks();
        } catch (\Throwable $e) {
            Log::error('Deleting Go task failed: ' . $e->getMessage());

            $this->goApiError = 'Could not delete task. Please try again.';
        }
    }

    public function render()
    {
        return view('livewire.task-manager', [
            'tasks' => Task::latest()->get(),
        ]);
    }
}
