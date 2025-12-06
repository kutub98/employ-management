@extends('layouts.user_type.auth')

@section('content')
    <div class="container py-4">

        <h2 class="mb-4">Welcome, {{ $user->name }}</h2>

        <!-- Stats -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card border-left-primary shadow h-100 p-3">
                    <h6>Total Tasks</h6>
                    <h2>{{ $totalTasks }}</h2>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-left-info shadow h-100 p-3">
                    <h6>In Progress</h6>
                    <h2>{{ $tasksByStatus['In Progress'] }}</h2>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card border-left-success shadow h-100 p-3">
                    <h6>Completed</h6>
                    <h2>{{ $tasksByStatus['Completed'] }}</h2>
                </div>
            </div>
        </div>

        <!-- User Progress -->
        <div class="card shadow mb-4">
            <div class="card-header bg-dark text-white">
                <h6 class="m-0 font-weight-bold">Your Progress</h6>
            </div>
            <div class="card-body">
                <div class="progress mb-2" style="height: 15px;">
                    <div class="progress-bar bg-success" role="progressbar" style="width: {{ $completedPercent }}%;"></div>
                </div>
                <strong>{{ $completedPercent }}% Completed</strong>
            </div>
        </div>

        <!-- Chart -->
        <div class="card shadow mb-4">
            <div class="card-header bg-primary text-white">
                <h6 class="m-0 font-weight-bold">Your Tasks Overview</h6>
            </div>
            <div class="card-body">
                <canvas id="userTasksChart" height="140"></canvas>
            </div>
        </div>

        <!-- User Tasks Table -->
        <div class="card shadow">
            <div class="card-header bg-secondary text-white">
                <h6 class="m-0 font-weight-bold">Your Tasks List</h6>
            </div>
            <div class="card-body">

                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Task</th>
                            <th>Status</th>
                            <th>Start</th>
                            <th>End</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($tasks as $task)
                            <tr>
                                <td>{{ $task->task_title }}</td>
                                <td>
                                    @if ($task->status === 'Pending')
                                        <span class="badge bg-warning">Pending</span>
                                    @elseif($task->status === 'In Progress')
                                        <span class="badge bg-info">In Progress</span>
                                    @else
                                        <span class="badge bg-success">Completed</span>
                                    @endif
                                </td>
                                <td>{{ $task->start_date }}</td>
                                <td>{{ $task->end_date }}</td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>

            </div>
        </div>

    </div>
@endsection


@push('dashboard')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function() {

            new Chart(document.getElementById('userTasksChart'), {
                type: 'bar',
                data: {
                    labels: ['Pending', 'In Progress', 'Completed'],
                    datasets: [{
                        label: 'Tasks',
                        data: [
                            {{ $tasksByStatus['Pending'] }},
                            {{ $tasksByStatus['In Progress'] }},
                            {{ $tasksByStatus['Completed'] }}
                        ],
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
@endpush
