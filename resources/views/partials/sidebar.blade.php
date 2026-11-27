<aside class="sidebar" id="sidebar">

    <div class="brand">
        <div class="brand-logo">
            <i class="bi bi-buildings-fill"></i>
        </div>

        <div class="brand-text">
            <h6>Employee Admin</h6>
            <span>MANAGEMENT SYSTEM</span>
        </div>
    </div>

    <div class="sidebar-menu">

        <div class="menu-heading">DASHBOARD</div>

        <a href="{{ route('dashboard') }}" class="menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('admin.roles.index') }}"
            class="menu-link {{ request()->routeIs('admin.roles.*') ? 'active' : '' }}">
            <i class="bi bi-shield-lock"></i>
            <span>Roles & Permissions</span>
        </a>

        <a href="{{ route('admin.permissions.index') }}"
            class="menu-link {{ request()->routeIs('admin.permissions.*') ? 'active' : '' }}">
            <i class="bi bi-key"></i>
            <span>Permissions</span>
        </a>

        <a href="{{ route('admin.users.index') }}"
            class="menu-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i>
            <span>User Management</span>
        </a>
        <a href="{{ route('admin.employees.index') }}"
            class="menu-link {{ request()->routeIs('admin.employees.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i>
            <span>Employees</span>
        </a>

        <a href="#" class="menu-link {{ request()->routeIs('analytics.*') ? 'active' : '' }}">
            <i class="bi bi-bar-chart"></i>
            <span>Analytics</span>
        </a>

        <div class="menu-heading mt-4">MANAGEMENT</div>

        <a href="#" class="menu-link {{ request()->routeIs('departments.*') ? 'active' : '' }}">
            <i class="bi bi-diagram-3"></i>
            <span>Departments</span>
        </a>

        <a href="#" class="menu-link {{ request()->routeIs('attendance.*') ? 'active' : '' }}">
            <i class="bi bi-calendar-check"></i>
            <span>Attendance</span>
        </a>

        <a href="#" class="menu-link {{ request()->routeIs('leaves.*') ? 'active' : '' }}">
            <i class="bi bi-calendar2-week"></i>
            <span>Leave Management</span>
        </a>

        <a href="#" class="menu-link {{ request()->routeIs('payroll.*') ? 'active' : '' }}">
            <i class="bi bi-wallet2"></i>
            <span>Payroll</span>
        </a>

        <a href="#" class="menu-link {{ request()->routeIs('projects.*') ? 'active' : '' }}">
            <i class="bi bi-briefcase"></i>
            <span>Projects</span>
        </a>

        <a href="#" class="menu-link {{ request()->routeIs('tasks.*') ? 'active' : '' }}">
            <i class="bi bi-kanban"></i>
            <span>Tasks</span>
        </a>

        <div class="menu-heading mt-4">APPLICATION</div>

        <a href="#" class="menu-link {{ request()->routeIs('chat.*') ? 'active' : '' }}">
            <i class="bi bi-chat-dots"></i>
            <span>Chat</span>
        </a>

        <a href="#" class="menu-link {{ request()->routeIs('email.*') ? 'active' : '' }}">
            <i class="bi bi-envelope"></i>
            <span>Email</span>
        </a>

        <a href="#" class="menu-link {{ request()->routeIs('notifications.*') ? 'active' : '' }}">
            <i class="bi bi-bell"></i>
            <span>Notifications</span>
        </a>

        <a href="#" class="menu-link {{ request()->routeIs('settings.*') ? 'active' : '' }}">
            <i class="bi bi-gear"></i>
            <span>Settings</span>
        </a>

    </div>

</aside>
