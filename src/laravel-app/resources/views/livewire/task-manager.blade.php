
<div class="dashboard">

    <header class="dashboard-header">
        <div>
            <h1>Task Manager</h1>
            <p>Manage all your tasks in one place.</p>
        </div>

        <span class="dashboard-badge">Laravel + Go API</span>
    </header>

    {{-- Synchronization --}}
    <div class="sync-container">
        <button
            type="button"
            wire:click="syncTasks"
            wire:loading.attr="disabled"
            wire:target="syncTasks"
            class="sync-button"
        >
            <span wire:loading.remove wire:target="syncTasks">
                <i class="fas fa-sync-alt"></i>
                Sync Tasks
            </span>

            <span wire:loading wire:target="syncTasks">
                Synchronizing...
            </span>
        </button>

        @if($syncMessage)
            <p class="{{ str_contains($syncMessage, 'successfully') ? 'success-message' : 'error-message' }}">
                {{ $syncMessage }}
            </p>
        @endif
    </div>

    <div class="dashboard-grid">

        {{-- Laravel Tasks --}}
        <section class="task-container">

            <div class="section-heading">
                <div>
                    <h2>My Tasks</h2>
                    <p>Tasks managed by Laravel</p>
                </div>
                <span class="section-label laravel-label">Laravel</span>
            </div>

            <form wire:submit="addTask" class="task-form">
                <input
                    type="text"
                    wire:model="title"
                    placeholder="Enter a new task..."
                >

                <button type="submit" class="add-button">
                    Add Task
                </button>
            </form>

            @error('title')
                <p class="error-message">{{ $message }}</p>
            @enderror

            <ul class="task-list">

                @forelse($tasks as $task)

                    <li class="task-item">

                        <div class="task-title">
                            <input
                                type="checkbox"
                                wire:click="toggleTask({{ $task->id }})"
                                @checked($task->is_completed)
                            >

                            <span class="{{ $task->is_completed ? 'completed' : '' }}">
                                {{ $task->title }}
                            </span>
                        </div>

                        <div class="task-actions">

                            <button
                                wire:click="editTask({{ $task->id }})"
                                class="edit-button"
                            >
                                Edit
                            </button>

                            <button
                                wire:click="deleteTask({{ $task->id }})"
                                wire:confirm="Are you sure you want to delete this task?"
                                class="delete-button"
                            >
                                Delete
                            </button>

                        </div>

                    </li>

                @empty

                    <li class="empty-message">
                        No Laravel tasks found.
                    </li>

                @endforelse

            </ul>

            @if($editingTaskId)

                <div class="edit-section">

                    <h3>Edit Task</h3>

                    <form wire:submit="updateTask">

                        <input
                            type="text"
                            wire:model="editingTitle"
                            class="edit-input"
                        >

                        @error('editingTitle')
                            <p class="error-message">{{ $message }}</p>
                        @enderror

                        <div class="task-actions">

                            <button type="submit" class="save-button">
                                Save Changes
                            </button>

                            <button
                                type="button"
                                wire:click="$set('editingTaskId', null)"
                                class="cancel-button"
                            >
                                Cancel
                            </button>

                        </div>

                    </form>

                </div>

            @endif

        </section>

        {{-- Go API Tasks --}}
        <section class="task-container">

            <div class="section-heading">
                <div>
                    <h2>Go Tasks</h2>
                    <p>Tasks managed by Go REST API</p>
                </div>

                <span class="section-label go-label">Go API</span>
            </div>

            @if($goTaskSuccess)
                <p class="success-message">
                    {{ $goTaskSuccess }}
                </p>
            @endif

            @if($goApiError)
                <p class="error-message">
                    {{ $goApiError }}
                </p>
            @endif

            <form wire:submit="addGoTask" class="task-form">

                <input
                    type="text"
                    wire:model="goTaskTitle"
                    placeholder="Enter a Go task..."
                >

                <button type="submit" class="go-add-button">
                    Add Task
                </button>

            </form>

            @error('goTaskTitle')
                <p class="error-message">{{ $message }}</p>
            @enderror

            <ul class="task-list">

                @forelse($goTasks as $goTask)

                    <li class="task-item">

                        <div class="task-title">
                            <span>{{ $goTask['title'] }}</span>
                        </div>

                        <div class="task-actions">

                            <button
                                wire:click="deleteGoTask({{ $goTask['id'] }})"
                                wire:confirm="Are you sure you want to delete this Go task?"
                                class="delete-button"
                            >
                                Delete
                            </button>

                        </div>

                    </li>

                @empty

                    <li class="empty-message">
                        No Go tasks found.
                    </li>

                @endforelse

            </ul>

            <button
                type="button"
                wire:click="loadGoTasks"
                class="refresh-button"
            >
                Refresh Go Tasks
            </button>

        </section>

    </div>

    <footer class="dashboard-footer">
        Task Manager — Powered by Laravel and Go
    </footer>

</div>
