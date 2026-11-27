<header class="topbar">

    <button class="sidebar-toggle" id="sidebarToggle">
        <i class="bi bi-layout-sidebar"></i>
    </button>

    <div class="top-search">
        <i class="bi bi-search"></i>
        <input type="text" placeholder="Search dashboards, apps, components...">
        <span class="search-shortcut">Ctrl K</span>
    </div>

    <div class="topbar-actions">

        <button class="top-icon">
            <i class="bi bi-arrows-fullscreen"></i>
        </button>

        <button class="top-icon" id="themeToggle">
            <i class="bi bi-moon"></i>
        </button>

        <button class="top-icon notification-btn">
            <i class="bi bi-bell"></i>
            <span class="notification-dot"></span>
        </button>

        <div class="dropdown profile-dropdown">
            
            @php
                $user = auth()->user();
                $nameParts = explode(' ', $user->name);
                $initials = '';
 
                foreach (array_slice($nameParts, 0, 2) as $part) {
                    $initials .= strtoupper(substr($part, 0, 1));
                }
            @endphp

            <button class="profile-button dropdown-toggle" type="button" data-bs-toggle="dropdown"
                aria-expanded="false">
                
                <div class="profile-avatar">{{ $initials }}</div>

                <div class="profile-info">
                    <strong>{{ $user->name }}</strong>
                    <small><i class="bi bi-shield-check"></i> Employee</small>
                </div>
            
            </button>

            <ul class="dropdown-menu dropdown-menu-end profile-menu">

                <li class="profile-menu-header">
                    <strong>{{ $user->name }}</strong>
                    <small>{{ $user->email }}</small>
                </li>

                <li>
                    <a class="dropdown-item" href="{{ route('profile.edit') }}">
                        <i class="bi bi-person"></i>
                        My Profile
                    </a>
                </li>

                <li>
                    <a class="dropdown-item" href="{{ route('profile.edit') }}">
                        <i class="bi bi-gear"></i>
                        Account Settings
                    </a>
                </li>

                <li>
                    <a class="dropdown-item" href="#">
                        <i class="bi bi-lock"></i>
                        Lock Screen
                    </a>
                </li>

                <li>
                    <hr class="dropdown-divider">
                </li>

                <li>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        
                        <button type="submit" class="dropdown-item logout-item">
                            <i class="bi bi-box-arrow-right"></i>
                            Sign Out
                        </button>
                    </form>
                </li>

            </ul>

        </div>

    </div>

</header>
