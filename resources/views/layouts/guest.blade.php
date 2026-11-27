<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ config('app.name', 'Employee Management') }} - Authentication</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #f4f6fb;
            min-height: 100vh;
        }

        .auth-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 30px;
        }

        .auth-container {
            width: 100%;
            max-width: 1100px;
            min-height: 650px;
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 50px rgba(30, 41, 59, 0.10);
            display: flex;
        }

        /* Left side form */
        .auth-form-section {
            width: 55%;
            padding: 55px 65px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .auth-brand {
            font-size: 24px;
            font-weight: 700;
            color: #2563eb;
            margin-bottom: 45px;
        }

        .auth-brand i {
            margin-right: 8px;
        }

        .auth-heading {
            font-size: 30px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 8px;
        }

        .auth-subheading {
            color: #64748b;
            margin-bottom: 30px;
        }

        .auth-form-section .form-label {
            font-size: 14px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 8px;
        }

        .auth-form-section .form-control {
            height: 48px;
            border-radius: 9px;
            border: 1px solid #dbe2ea;
            font-size: 14px;
            padding: 12px 15px;
        }

        .auth-form-section .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        }

        .auth-input-group {
            position: relative;
        }

        .auth-input-group .form-control {
            padding-right: 45px;
        }

        .password-toggle {
            position: absolute;
            top: 50%;
            right: 14px;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            color: #64748b;
            cursor: pointer;
        }

        .auth-btn {
            height: 48px;
            width: 100%;
            border-radius: 9px;
            background: #2563eb;
            border: none;
            color: #fff;
            font-weight: 600;
            transition: 0.2s;
        }

        .auth-btn:hover {
            background: #1d4ed8;
            color: #fff;
        }

        .auth-link {
            color: #2563eb;
            font-weight: 600;
            text-decoration: none;
        }

        .auth-link:hover {
            text-decoration: underline;
        }

        /* Right side welcome panel */
        .auth-welcome-section {
            width: 45%;
            background: linear-gradient(135deg, #2563eb, #4f46e5, #7c3aed);
            color: #fff;
            padding: 55px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .auth-welcome-section::before {
            content: '';
            position: absolute;
            width: 350px;
            height: 350px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.07);
            top: -100px;
            right: -120px;
        }

        .auth-welcome-section::after {
            content: '';
            position: absolute;
            width: 280px;
            height: 280px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.06);
            bottom: -100px;
            left: -100px;
        }

        .auth-welcome-content {
            position: relative;
            z-index: 1;
        }

        .auth-welcome-icon {
            width: 85px;
            height: 85px;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.15);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 38px;
            margin-bottom: 30px;
        }

        .auth-welcome-section h2 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 18px;
        }

        .auth-welcome-section p {
            color: rgba(255, 255, 255, 0.85);
            font-size: 15px;
            line-height: 1.8;
        }

        .auth-feature {
            margin-top: 30px;
        }

        .auth-feature-item {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 18px;
            font-size: 14px;
        }

        .auth-feature-item i {
            font-size: 18px;
        }

        /* Responsive */
        @media (max-width: 900px) {
            .auth-container {
                max-width: 650px;
            }

            .auth-form-section {
                width: 100%;
                padding: 45px;
            }

            .auth-welcome-section {
                display: none;
            }
        }

        @media (max-width: 576px) {
            .auth-wrapper {
                padding: 15px;
            }

            .auth-container {
                min-height: auto;
                border-radius: 15px;
            }

            .auth-form-section {
                padding: 30px 22px;
            }

            .auth-brand {
                margin-bottom: 30px;
            }

            .auth-heading {
                font-size: 26px;
            }
        }
    </style>
</head>

<body>

    <div class="auth-wrapper">

        <div class="auth-container">

            <!-- Form Section -->
            <div class="auth-form-section">

                <div class="auth-brand">
                    <i class="bi bi-people-fill"></i>
                    Employee Management
                </div>

                {{ $slot }}

            </div>

            <!-- Welcome Section -->
            <div class="auth-welcome-section">

                <div class="auth-welcome-content">

                    <div class="auth-welcome-icon">
                        <i class="bi bi-people"></i>
                    </div>

                    <h2>Manage Your Team Smarter</h2>

                    <p>
                        Manage employees, track attendance, organize departments
                        and streamline your workplace from one central platform.
                    </p>

                    <div class="auth-feature">

                        <div class="auth-feature-item">
                            <i class="bi bi-check-circle-fill"></i>
                            Employee Management
                        </div>

                        <div class="auth-feature-item">
                            <i class="bi bi-check-circle-fill"></i>
                            Attendance Tracking
                        </div>

                        <div class="auth-feature-item">
                            <i class="bi bi-check-circle-fill"></i>
                            Department Organization
                        </div>

                        <div class="auth-feature-item">
                            <i class="bi bi-check-circle-fill"></i>
                            Secure Authentication
                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>