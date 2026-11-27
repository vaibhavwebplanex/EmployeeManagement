@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')

    <div class="breadcrumb-area">
        <i class="bi bi-house"></i>
        <i class="bi bi-chevron-right"></i>
        <span>Dashboard</span>
    </div>

    <div class="page-heading">
        <h3>Dashboard</h3>
        <p>Welcome back! Here's your complete employee overview.</p>
    </div>

    {{-- Statistics Cards --}}
    <div class="row g-3 mb-4">

        <div class="col-xl-3 col-md-6">
            <div class="stat-card purple">
                <div class="stat-card-content">
                    <span>Total Employees</span>
                    <h2>1,248</h2>
                    <small><i class="bi bi-arrow-up"></i> 12.5% vs last month</small>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-people"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="stat-card green">
                <div class="stat-card-content">
                    <span>Present Today</span>
                    <h2>1,102</h2>
                    <small><i class="bi bi-arrow-up"></i> 8.7% vs last month</small>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-person-check"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="stat-card cyan">
                <div class="stat-card-content">
                    <span>On Leave</span>
                    <h2>86</h2>
                    <small><i class="bi bi-arrow-down"></i> 2.4% vs last month</small>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-calendar-minus"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="stat-card orange">
                <div class="stat-card-content">
                    <span>Open Positions</span>
                    <h2>24</h2>
                    <small><i class="bi bi-arrow-up"></i> 4 new this month</small>
                </div>
                <div class="stat-icon">
                    <i class="bi bi-briefcase"></i>
                </div>
            </div>
        </div>

    </div>

    {{-- Module Cards --}}
    <div class="row g-3 mb-4">

        @php
            $modules = [
                ['Employees', 'Employee directory', 'bi-people', 'purple-icon'],
                ['Departments', 'Teams & departments', 'bi-diagram-3', 'green-icon'],
                ['Attendance', 'Attendance tracking', 'bi-calendar-check', 'orange-icon'],
                ['Payroll', 'Salary & payments', 'bi-wallet2', 'cyan-icon'],
                ['Projects', 'Projects & tasks', 'bi-briefcase', 'violet-icon'],
                ['Leave', 'Requests & approvals', 'bi-calendar2-week', 'pink-icon'],
            ];
        @endphp

        @foreach ($modules as $module)
            <div class="col-xl-2 col-md-4 col-6">

                <div class="module-card">

                    <i class="bi {{ $module[2] }} {{ $module[3] }}"></i>

                    <h6>{{ $module[0] }}</h6>

                    <p>{{ $module[1] }}</p>

                </div>

            </div>
        @endforeach

    </div>

    {{-- Charts --}}
    <div class="row g-3">

        <div class="col-xl-8">
            <div class="chart-card">

                <div class="chart-header">
                    <div>
                        <i class="bi bi-graph-up"></i>
                        <strong>Employee Growth</strong>
                    </div>

                    <a href="#">View details ↗</a>
                </div>

                <div class="chart-container">
                    <canvas id="employeeGrowthChart"></canvas>
                </div>

            </div>
        </div>

        <div class="col-xl-4">
            <div class="chart-card">

                <div class="chart-header">
                    <div>
                        <i class="bi bi-bar-chart"></i>
                        <strong>Department Overview</strong>
                    </div>

                    <a href="#">Details ↗</a>
                </div>

                <div class="chart-container">
                    <canvas id="departmentChart"></canvas>
                </div>

            </div>
        </div>

    </div>

    {{-- @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {

                // Employee Growth Chart
                const growthCanvas = document.getElementById('employeeGrowthChart');

                if (growthCanvas) {
                    new Chart(growthCanvas, {
                        type: 'line',
                        data: {
                            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug'],
                            datasets: [{
                                label: 'Employees',
                                data: [650, 720, 900, 850, 1050, 1000, 1150, 1248],
                                borderColor: '#625bff',
                                backgroundColor: 'rgba(98, 91, 255, 0.10)',
                                fill: true,
                                tension: 0.4,
                                pointRadius: 0,
                                borderWidth: 2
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
                                    grid: {
                                        color: getGridColor(),
                                        borderDash: [4, 4]
                                    },
                                    ticks: {
                                        color: getTextColor(),
                                        callback: function(value) {
                                            return value.toLocaleString();
                                        }
                                    }
                                },
                                x: {
                                    grid: {
                                        display: false
                                    },
                                    ticks: {
                                        color: getTextColor()
                                    }
                                }
                            }
                        }
                    });
                }

                // Department Chart
                const departmentCanvas = document.getElementById('departmentChart');

                if (departmentCanvas) {
                    new Chart(departmentCanvas, {
                        type: 'bar',
                        data: {
                            labels: ['IT', 'HR', 'Sales', 'Finance', 'Marketing', 'Admin', 'Support'],
                            datasets: [{
                                label: 'Employees',
                                data: [3200, 4100, 3800, 5200, 4600, 3100, 2800],
                                backgroundColor: '#895cf6',
                                borderRadius: 5,
                                barThickness: 24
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
                                    beginAtZero: true,
                                    grid: {
                                        color: getGridColor(),
                                        borderDash: [4, 4]
                                    },
                                    ticks: {
                                        color: getTextColor()
                                    }
                                },
                                x: {
                                    grid: {
                                        display: false
                                    },
                                    ticks: {
                                        color: getTextColor()
                                    }
                                }
                            }
                        }
                    });
                }

                function getGridColor() {
                    return document.body.classList.contains('dark-mode') ?
                        '#334155' :
                        '#e8edf3';
                }

                function getTextColor() {
                    return document.body.classList.contains('dark-mode') ?
                        '#94a3b8' :
                        '#64748b';
                }

                // Sidebar Toggle
                const sidebarToggle = document.getElementById('sidebarToggle');

                if (sidebarToggle) {
                    sidebarToggle.addEventListener('click', function() {
                        const sidebar = document.getElementById('sidebar');
                        const mainArea = document.querySelector('.main-area');

                        if (window.innerWidth <= 991) {
                            sidebar.classList.toggle('mobile-open');
                        } else {
                            sidebar.classList.toggle('collapsed');
                            mainArea.classList.toggle('expanded');
                        }
                    });
                }

                // Dark Mode Toggle
                const themeToggle = document.getElementById('themeToggle');

                if (themeToggle) {
                    themeToggle.addEventListener('click', function() {
                        document.body.classList.toggle('dark-mode');

                        const icon = themeToggle.querySelector('i');

                        if (document.body.classList.contains('dark-mode')) {
                            icon.classList.remove('bi-moon');
                            icon.classList.add('bi-sun');
                        } else {
                            icon.classList.remove('bi-sun');
                            icon.classList.add('bi-moon');
                        }
                    });
                }

            });
        </script>
    @endpush --}}

@endsection
