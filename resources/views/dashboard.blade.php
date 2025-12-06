@extends('layouts.user_type.auth')

@section('content')
    <div class="container py-4">
        <h1 class="h3 mb-4 text-gray-800">Dashboard</h1>

        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card border-left-primary shadow h-100 py-3">
                    <div class="card-body text-center">
                        <h5 class="text-primary">Total Users</h5>
                        <h2 class="font-weight-bold text-primary">{{ $totalUsers }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-left-success shadow h-100 py-3">
                    <div class="card-body text-center">
                        <h5 class="text-success">Total Tasks</h5>
                        <h2 class="font-weight-bold text-success">{{ $totalTasks }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-left-info shadow h-100 py-3">
                    <div class="card-body text-center">
                        <h5 class="text-info">Assigned Tasks</h5>
                        <h2 class="font-weight-bold text-info">{{ $assignedTasks }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border-left-warning shadow h-100 py-3">
                    <div class="card-body text-center">
                        <h5 class="text-warning">Unassigned Tasks</h5>
                        <h2 class="font-weight-bold text-warning">{{ $unassignedTasks }}</h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="row mb-5">
            <div class="col-lg-6 mb-4">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h6 class="m-0 text-white font-weight-bold">Tasks by Statistic</h6>
                    </div>
                    <div class="card-body">
                        <canvas id="tasksStatusDoughnut"></canvas>
                    </div>
                </div>
            </div>

            <div class="col-lg-6 mb-4">
                <div class="card shadow">
                    <div class="card-header bg-info text-white">
                        <h6 class="m-0 font-weight-bold">Tasks by Statistics</h6>
                    </div>
                    <div class="card-body">
                        <canvas id="tasksStatusBar"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- User Progress Table -->
        <div class="card shadow mb-4">
            <div class="card-header bg-dark text-white">
                <h6 class="m-0 text-white font-weight-bold">User Task Progress</h6>
            </div>
            <div class="card-body">

                <div class="table-responsive">
                    <table class="table table-bordered table-striped" width="100%" cellspacing="0">
                        <thead class="thead-light">
                            <tr>
                                <th>User</th>
                                <th>Pending</th>
                                <th>In Progress</th>
                                <th>Completed</th>
                                <th>Progress</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach ($usersProgress as $user)
                                @php
                                    $total = $user->total_tasks_count ?: 1;
                                    $completedPercent = round(($user->completed_tasks_count / $total) * 100);
                                @endphp

                                <tr>
                                    <td><strong>{{ $user->name }}</strong></td>

                                    <td><span class="badge bg-warning text-dark">{{ $user->pending_tasks_count }}</span>
                                    </td>
                                    <td><span class="badge bg-info">{{ $user->in_progress_tasks_count }}</span></td>
                                    <td><span class="badge bg-success">{{ $user->completed_tasks_count }}</span></td>

                                    <!-- PROGRESS BAR -->
                                    <td style="min-width: 200px">
                                        <div class="progress" style="height: 10px;">
                                            <div class="progress-bar bg-success" role="progressbar"
                                                style="width: {{ $completedPercent }}%;"
                                                aria-valuenow="{{ $completedPercent }}" aria-valuemin="0"
                                                aria-valuemax="100">
                                            </div>
                                        </div>
                                        <small class="text-muted">{{ $completedPercent }}% Completed</small>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>

            </div>
        </div>
    </div>
@endsection


@push('dashboard')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const pending = {{ $tasksByStatus['Pending'] ?? 0 }};
            const inProgress = {{ $tasksByStatus['In Progress'] ?? 0 }};
            const completed = {{ $tasksByStatus['Completed'] ?? 0 }};

            /* ========================
               Doughnut Chart
            ========================= */
            new Chart(document.getElementById('tasksStatusDoughnut'), {
                type: 'doughnut',
                data: {
                    labels: ['Pending', 'In Progress', 'Completed'],
                    datasets: [{
                        data: [pending, inProgress, completed],
                        backgroundColor: ['#f39c12', '#3498db', '#2ecc71'],
                        borderWidth: 2,
                        borderColor: '#fff',
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });

            /* ========================
               Bar Chart
            ========================= */
            new Chart(document.getElementById('tasksStatusBar'), {
                type: 'bar',
                data: {
                    labels: ['Pending', 'In Progress', 'Completed'],
                    datasets: [{
                        label: 'Tasks',
                        data: [pending, inProgress, completed],
                        backgroundColor: ['#f39c12', '#3498db', '#2ecc71'],
                        borderColor: ['#e67e22', '#2980b9', '#27ae60'],
                        borderWidth: 2,
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true
                        },
                        x: {
                            grid: {
                                display: false
                            }
                        }
                    }
                }
            });

        });
    </script>

    <style>
        #tasksStatusDoughnut,
        #tasksStatusBar {
            height: 300px !important;
        }
    </style>
@endpush
