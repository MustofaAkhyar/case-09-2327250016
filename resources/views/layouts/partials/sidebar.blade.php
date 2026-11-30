<aside class="sidebar offcanvas-lg offcanvas-start" tabindex="-1" id="sidebarMenu">
    <div class="sidebar-inner">

        <div class="sidebar-brand d-flex align-items-center justify-content-between">
            <a href="{{ route('dashboard') }}">
                <span class="brand-icon"><i class="bi bi-calendar-check-fill"></i></span>
                <span>Cuti<br>Karyawan</span>
            </a>
            <button type="button" class="btn-close btn-close-white d-lg-none"
                    data-bs-dismiss="offcanvas" data-bs-target="#sidebarMenu" aria-label="Tutup"></button>
        </div>

        <div class="sidebar-section">Menu Utama</div>

        <ul class="sidebar-nav">
            @if (auth()->user()->isAdmin())

                @php
                    $pendingRegistrations = \App\Models\User::employees()
                        ->where('registration_status', \App\Models\User::STATUS_PENDING)
                        ->count();
                    $pendingLeaveRequests = \App\Models\LeaveRequest::pending()->count();
                @endphp

                <li>
                    <a href="{{ route('admin.dashboard') }}"
                       class="nav-item-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.registrations.index') }}"
                       class="nav-item-link {{ request()->routeIs('admin.registrations.*') ? 'active' : '' }}">
                        <i class="bi bi-person-check"></i> Verifikasi Pendaftaran
                        @if ($pendingRegistrations > 0)
                            <span class="badge rounded-pill text-bg-warning ms-auto">{{ $pendingRegistrations }}</span>
                        @endif
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.leave-requests.index') }}"
                       class="nav-item-link {{ request()->routeIs('admin.leave-requests.*') ? 'active' : '' }}">
                        <i class="bi bi-calendar2-check"></i> Verifikasi Cuti
                        @if ($pendingLeaveRequests > 0)
                            <span class="badge rounded-pill text-bg-warning ms-auto">{{ $pendingLeaveRequests }}</span>
                        @endif
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.announcements.index') }}"
                       class="nav-item-link {{ request()->routeIs('admin.announcements.*') ? 'active' : '' }}">
                        <i class="bi bi-megaphone"></i> Pengumuman
                    </a>
                </li>

            @elseif (auth()->user()->isApproved())

                <li>
                    <a href="{{ route('employee.dashboard') }}"
                       class="nav-item-link {{ request()->routeIs('employee.dashboard') ? 'active' : '' }}">
                        <i class="bi bi-speedometer2"></i> Dashboard
                    </a>
                </li>

                <li>
                    <a href="{{ route('employee.leave-requests.create') }}"
                       class="nav-item-link {{ request()->routeIs('employee.leave-requests.create') ? 'active' : '' }}">
                        <i class="bi bi-calendar-plus"></i> Pengajuan Cuti
                    </a>
                </li>

                <li>
                    <a href="{{ route('employee.leave-requests.index') }}"
                       class="nav-item-link {{ request()->routeIs('employee.leave-requests.index', 'employee.leave-requests.show') ? 'active' : '' }}">
                        <i class="bi bi-clock-history"></i> Riwayat Cuti
                    </a>
                </li>

                <li>
                    <a href="{{ route('employee.announcements.index') }}"
                       class="nav-item-link {{ request()->routeIs('employee.announcements.*') ? 'active' : '' }}">
                        <i class="bi bi-megaphone"></i> Pengumuman
                    </a>
                </li>

            @else

                <li>
                    <a href="{{ route('employee.registration.status') }}"
                       class="nav-item-link {{ request()->routeIs('employee.registration.status') ? 'active' : '' }}">
                        <i class="bi bi-person-check"></i> Status Pendaftaran
                    </a>
                </li>

            @endif
        </ul>

        <div class="sidebar-footer">
            Sistem Informasi Pengajuan Cuti Karyawan
        </div>
    </div>
</aside>
