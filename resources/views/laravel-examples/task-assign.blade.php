@extends('layouts.user_type.auth')

@section('content')
    <div class="container py-4">

        <div class="d-flex justify-content-between mb-4">
            <h2>Task Management</h2>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addTaskModal">
                Add Task
            </button>
        </div>

        {{-- FILTERS --}}
        <div class="row mb-3 g-2">
            <div class="col-md-2">
                <input type="text" id="filterName" placeholder="Name..." class="form-control">
            </div>
            <div class="col-md-2">
                <input type="text" id="filterEmail" placeholder="Email..." class="form-control">
            </div>
            <div class="col-md-2">
                <select id="filterStatus" class="form-select">
                    <option value="">All Status</option>
                    <option>Pending</option>
                    <option>In Progress</option>
                    <option>Completed</option>
                </select>
            </div>
            <div class="col-md-2">
                <input type="date" id="filterStart" class="form-control">
            </div>
            <div class="col-md-2">
                <input type="date" id="filterEnd" class="form-control">
            </div>
        </div>

        {{-- LOADER --}}
        <div id="spinner" class="text-center d-none">
            <div class="spinner-border"></div>
            <p>Loading...</p>
        </div>

        {{-- TABLE DATA --}}
        <div id="taskData">
            @include('laravel-examples.task-table')
        </div>
    </div>

    {{-- ADD TASK MODAL --}}
    <div class="modal fade" id="addTaskModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-primary text-white">
                    <h5 class="modal-title">Add New Task</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger d-none" id="taskError"></div>
                    <form id="addTaskForm" action="{{ route('tasks.store') }}" method="POST">
                        @csrf
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Task Title</label>
                                <input type="text" name="task_title" class="form-control">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Task Description</label>
                                <textarea name="description" class="form-control shadow-sm" rows="3" placeholder="Enter task description"></textarea>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Task Type</label>
                                <select name="task_type" class="form-select">
                                    <option value="Development">Development</option>
                                    <option value="Design">Design</option>
                                    <option value="Testing">Testing</option>
                                    <option value="Deployment">Deployment</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Start Date</label>
                                <input type="date" name="start_date" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">End Date</label>
                                <input type="date" name="end_date" class="form-control">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Assign to Employee</label>
                                <select name="assigned_user" class="form-select">
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Status</label>
                                <select name="status" class="form-select">
                                    <option value="Pending">Pending</option>
                                    {{-- <option value="In Progress">In Progress</option>
                                    <option value="Completed">Completed</option> --}}
                                </select>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Create Task</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- EDIT TASK MODAL --}}
    <div class="modal fade" id="editTaskModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header bg-warning text-dark">
                    <h5 class="modal-title">Edit Task</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger d-none" id="editTaskError"></div>
                    <form id="editTaskForm">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="task_id" id="editTaskId">
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Task Title</label>
                                <input type="text" name="task_title" id="editTaskTitle" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Task Description</label>
                                <textarea name="description" id="editTaskDescription" class="form-control shadow-sm" rows="3"></textarea>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Task Type</label>
                                <select name="task_type" id="editTaskType" class="form-select">
                                    <option value="Development">Development</option>
                                    <option value="Design">Design</option>
                                    <option value="Testing">Testing</option>
                                    <option value="Deployment">Deployment</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Start Date</label>
                                <input type="date" name="start_date" id="editStartDate" class="form-control">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">End Date</label>
                                <input type="date" name="end_date" id="editEndDate" class="form-control">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label class="form-label">Assign to Employee</label>
                                <select name="assigned_user" id="editAssignedUser" class="form-select">
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Status</label>
                                <select name="status" id="editStatus" class="form-select">
                                    <option value="Pending">Pending</option>
                                    {{-- <option value="In Progress">In Progress</option>
                                    <option value="Completed">Completed</option> --}}
                                </select>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-warning w-100">Update Task</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const filterName = document.getElementById('filterName');
            const filterEmail = document.getElementById('filterEmail');
            const filterStatus = document.getElementById('filterStatus');
            const filterStart = document.getElementById('filterStart');
            const filterEnd = document.getElementById('filterEnd');
            const spinner = document.getElementById('spinner');
            const taskData = document.getElementById('taskData');

            // FILTER & AJAX TABLE
            function getFilterParams() {
                return {
                    name: filterName.value,
                    email: filterEmail.value,
                    status: filterStatus.value,
                    start_date: filterStart.value,
                    end_date: filterEnd.value,
                };
            }

            function buildUrlWithParams(url, params) {
                return `${url}?${new URLSearchParams(params).toString()}`;
            }

            async function fetchData(url = "{{ route('tasks.index') }}") {
                spinner.classList.remove("d-none");
                const params = getFilterParams();
                url = buildUrlWithParams(url, params);

                const res = await fetch(url, {
                    headers: {
                        "X-Requested-With": "XMLHttpRequest"
                    }
                });
                taskData.innerHTML = await res.text();
                setPaginationEvents();
                setActionButtons();
                spinner.classList.add("d-none");
            }

            function setPaginationEvents() {
                document.querySelectorAll("#taskData .pagination a").forEach(a => {
                    a.onclick = function(e) {
                        e.preventDefault();
                        fetchData(this.href);
                    };
                });
            }

            filterName.onkeyup =
                filterEmail.onkeyup =
                filterStart.onchange =
                filterEnd.onchange =
                filterStatus.onchange = () => fetchData();

            setPaginationEvents();

            // ADD TASK AJAX
            document.getElementById("addTaskForm").addEventListener("submit", async function(e) {
                e.preventDefault();
                let formData = new FormData(this);
                const res = await fetch("{{ route('tasks.store') }}", {
                    method: "POST",
                    body: formData,
                    headers: {
                        "X-Requested-With": "XMLHttpRequest"
                    }
                });
                const data = await res.json();

                if (data.success) {
                    bootstrap.Modal.getInstance(document.getElementById("addTaskModal")).hide();
                    fetchData();

                    Swal.fire({
                        icon: 'success',
                        title: 'Added!',
                        text: 'Task Added Successfully',
                        timer: 2000,
                        showConfirmButton: false
                    });
                } else if (data.errors) {
                    const errorDiv = document.getElementById("taskError");
                    errorDiv.innerHTML = Object.values(data.errors).flat().join("<br>");
                    errorDiv.classList.remove("d-none");
                }
            });

            // SET EDIT & DELETE BUTTONS
            function setActionButtons() {
                document.querySelectorAll(".editTaskBtn").forEach(btn => {
                    btn.onclick = async () => {
                        const taskId = btn.dataset.id;
                        const res = await fetch(`/tasks/${taskId}`);
                        const task = await res.json();
                        document.getElementById("editTaskId").value = task.id;
                        document.getElementById("editTaskTitle").value = task.task_title;
                        document.getElementById("editTaskDescription").value = task.description;
                        document.getElementById("editTaskType").value = task.task_type;
                        document.getElementById("editStartDate").value = task.start_date;
                        document.getElementById("editEndDate").value = task.end_date;
                        document.getElementById("editAssignedUser").value = task.assigned_user;
                        document.getElementById("editStatus").value = task.status;
                        new bootstrap.Modal(document.getElementById("editTaskModal")).show();
                    };
                });

                document.querySelectorAll(".deleteTaskBtn").forEach(btn => {
                    btn.onclick = async () => {
                        const result = await Swal.fire({
                            title: 'Are you sure?',
                            text: "This task will be deleted!",
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#d33',
                            cancelButtonColor: '#3085d6',
                            confirmButtonText: 'Yes, delete it!'
                        });

                        if (result.isConfirmed) {
                            const taskId = btn.dataset.id;
                            const res = await fetch(`/tasks/${taskId}`, {
                                method: "DELETE",
                                headers: {
                                    "X-CSRF-TOKEN": "{{ csrf_token() }}",
                                    "X-Requested-With": "XMLHttpRequest"
                                }
                            });
                            const data = await res.json();
                            if (data.success) {
                                fetchData();
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Deleted!',
                                    text: 'Task has been deleted.',
                                    timer: 2000,
                                    showConfirmButton: false
                                });
                            }
                        }
                    };
                });
            }

            // EDIT TASK AJAX
            document.getElementById("editTaskForm").addEventListener("submit", async function(e) {
                e.preventDefault();
                const taskId = document.getElementById("editTaskId").value;
                const formData = new FormData(this);
                formData.append('_method', 'PUT'); // Laravel recognizes PUT

                const res = await fetch(`{{ route('tasks.update', '') }}/${taskId}`, {
                    method: 'POST',
                    body: formData,
                    headers: {

                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });

                const data = await res.json();

                if (data.success) {
                    bootstrap.Modal.getInstance(document.getElementById("editTaskModal")).hide();
                    fetchData();

                    Swal.fire({
                        icon: 'success',
                        title: 'Updated!',
                        text: 'Task Updated Successfully',
                        timer: 2000,
                        showConfirmButton: false
                    });
                } else if (data.errors) {
                    const errorDiv = document.getElementById("editTaskError");
                    errorDiv.innerHTML = Object.values(data.errors).flat().join("<br>");
                    errorDiv.classList.remove("d-none");
                }
            });

            setActionButtons();
        });
    </script>
@endsection
