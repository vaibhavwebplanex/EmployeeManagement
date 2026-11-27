<!DOCTYPE html>
<html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>@yield('title', 'Dashboard') | Employee Management</title>

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

        <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
    </head>

    <body>

        <div class="admin-wrapper">

            @include('partials.sidebar')

            <div class="main-area">

                @include('partials.navbar')

                <main class="content-area">
                    @yield('content')
                </main>

            </div>

        </div>

        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

        @stack('scripts')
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
    </body>

</html>
