@extends('layouts.user_type.auth')

@section('content')
    <div class="container py-4">
        <h2 class="mb-4 text-primary">My Tasks</h2>

        <div class="row g-3">
            <!-- Assigned Column -->
            <div class="col-md-4">
                <h5 class="mb-3 text-secondary">Assigned</h5>
                <div id="assignedTasks" class="task-column p-2 bg-light rounded shadow-sm" style="min-height: 400px;"></div>
            </div>

            <!-- In Progress Column -->
            <div class="col-md-4">
                <h5 class="mb-3 text-warning">In Progress</h5>
                <div id="inProgressTasks" class="task-column p-2 bg-light rounded shadow-sm" style="min-height: 400px;">
                </div>
            </div>

            <!-- Done Column -->
            <div class="col-md-4">
                <h5 class="mb-3 text-success">Done</h5>
                <div id="doneTasks" class="task-column p-2 bg-light rounded shadow-sm" style="min-height: 400px;"></div>
            </div>
        </div>
    </div>

    <style>
        .task-card {
            background: #fff;
            border-left: 4px solid #0d6efd;
            border-radius: 8px;
            padding: 12px 16px;
            margin-bottom: 12px;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.05);
            cursor: grab;
        }

        .task-card:active {
            cursor: grabbing;
        }

        .assigned {
            border-left-color: #6c757d;
        }

        .in-progress {
            border-left-color: #ffc107;
        }

        .done {
            border-left-color: #198754;
        }

        .saveStatus {
            font-size: 0.75rem;
        }
    </style>

    <!-- SortableJS -->
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>

    <script>
        async function fetchMyTasks() {
            const res = await fetch("{{ route('tasks.my') }}", {
                headers: {
                    "X-Requested-With": "XMLHttpRequest"
                }
            });

            const data = await res.json();
            if (data.success) renderTasks(data.tasks);
        }

        function renderTasks(tasks) {
            const assignedEl = document.getElementById('assignedTasks');
            const inProgressEl = document.getElementById('inProgressTasks');
            const doneEl = document.getElementById('doneTasks');

            assignedEl.innerHTML = '';
            inProgressEl.innerHTML = '';
            doneEl.innerHTML = '';

            const createTaskCard = (task, statusClass) => {
                const shortDesc = task.description ?
                    task.description.substring(0, 80) + (task.description.length > 80 ? "..." : "") :
                    "No description";

                const card = document.createElement('div');
                card.className = `task-card ${statusClass}`;
                card.dataset.id = task.id;

                card.innerHTML = `
                    <strong>${task.task_title}</strong>

                    <p class="text-dark small mb-1">
                        <strong>Description:</strong> ${shortDesc}
                    </p>

                    <p class="mb-1 text-muted" style="font-size:0.85rem;">
                        ${task.start_date} → ${task.end_date}
                    </p>

                    <span class="badge bg-${
                        statusClass === 'assigned'
                            ? 'secondary'
                            : statusClass === 'in-progress'
                                ? 'warning text-dark'
                                : 'success'
                    }">${task.status}</span>

                    <div class="mt-3">
                        <label class="small text-muted mb-1"><strong>Feedback:</strong></label>
                        <textarea class="form-control feedbackInput" rows="2"
                            data-id="${task.id}"
                            placeholder="Write feedback...">${task.feedback ?? ''}</textarea>
                        <small class="text-success saveStatus d-none">Saved ✓</small>
                    </div>
                `;

                return card;
            };

            tasks.Assigned.forEach(task => assignedEl.appendChild(createTaskCard(task, 'assigned')));
            tasks["In Progress"].forEach(task => inProgressEl.appendChild(createTaskCard(task, 'in-progress')));
            tasks.Done.forEach(task => doneEl.appendChild(createTaskCard(task, 'done')));

            initDragAndDrop();
            initLiveFeedback();
        }

        function initDragAndDrop() {
            const lists = ['assignedTasks', 'inProgressTasks', 'doneTasks'];

            lists.forEach(listId => {
                new Sortable(document.getElementById(listId), {
                    group: 'tasks',
                    animation: 150,

                    onAdd: async function(evt) {
                        const taskId = evt.item.dataset.id;
                        let newStatus = '';

                        if (listId === 'assignedTasks') newStatus = 'Pending';
                        if (listId === 'inProgressTasks') newStatus = 'In Progress';
                        if (listId === 'doneTasks') newStatus = 'Completed';

                        await fetch(`/tasks/${taskId}/update-status`, {
                            method: 'PATCH',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                status: newStatus
                            })
                        });

                        evt.item.querySelector("span").textContent = newStatus;
                    }
                });
            });
        }

        function initLiveFeedback() {
            document.querySelectorAll(".feedbackInput").forEach(textarea => {
                let timeout = null;

                textarea.addEventListener("input", function() {
                    const saveStatus = this.parentElement.querySelector(".saveStatus");
                    saveStatus.classList.add("d-none");

                    clearTimeout(timeout);

                    timeout = setTimeout(() => {
                        saveFeedback(this.dataset.id, this.value, saveStatus);
                    }, 600); // Auto-save after 600ms
                });

                textarea.addEventListener("blur", function() {
                    const saveStatus = this.parentElement.querySelector(".saveStatus");
                    saveFeedback(this.dataset.id, this.value, saveStatus);
                });
            });
        }

        async function saveFeedback(taskId, feedback, saveStatusElement) {
            await fetch(`/tasks/${taskId}/feedback`, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
                },
                body: JSON.stringify({
                    feedback
                })
            });

            saveStatusElement.classList.remove("d-none");
        }

        // Load tasks on page load
        fetchMyTasks();
    </script>
@endsection
