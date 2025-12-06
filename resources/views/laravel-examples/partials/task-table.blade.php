<tbody>
    @forelse ($tasks as $task)
        <tr>
            <td>{{ $task->user->name }}</td>
            <td>{{ $task->user->email }}</td>
            <td><img src="{{ $task->user->photo ?? 'https://via.placeholder.com/40' }}" class="rounded-circle"
                    width="40"></td>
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
            <td class="d-flex gap-2">
                <button>Edit</button>
                <button>Delete</button>
            </td>
        </tr>
    @empty
        <tr>
            <td colspan="9" class="text-center text-muted">No tasks found</td>
        </tr>
    @endforelse
</tbody>
