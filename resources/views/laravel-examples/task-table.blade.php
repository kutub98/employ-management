<div id="taskTableWrapper">
    <div class="card">
        <div class="card-body table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Feedback</th>
                        <th>Photo</th>
                        <th>Title</th>
                        <th>Type</th>
                        <th>Start</th>
                        <th>End</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($tasks as $task)
                        <tr>
                            <td>{{ $task->user->name }}</td>
                            <td>{{ $task->user->email }}</td>
                            <td>{{ $task->feedback }}</td>
                            <td>
                                <img src="{{ $task->user->photo ?? 'https://via.placeholder.com/40' }}"
                                    class="rounded-circle" width="40">
                            </td>
                            <td>{{ $task->task_title }}</td>
                            <td>{{ $task->task_type }}</td>
                            <td>{{ $task->start_date }}</td>
                            <td>{{ $task->end_date }}</td>
                            <td>
                                <span
                                    class="badge
                                    @if ($task->status == 'Pending') bg-primary
                                    @elseif ($task->status == 'In Progress') bg-warning
                                    @else bg-success @endif">
                                    {{ $task->status }}
                                </span>
                            </td>
                            <td>
                                <button class="btn btn-sm btn-warning editTaskBtn"
                                    data-id="{{ $task->id }}">Edit</button>
                                <button class="btn btn-sm btn-danger deleteTaskBtn"
                                    data-id="{{ $task->id }}">Delete</button>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted">No tasks found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-end">
            {{ $tasks->links() }}
        </div>
    </div>
</div>
