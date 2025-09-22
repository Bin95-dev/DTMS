@php
    use Illuminate\Support\Facades\Auth;
@endphp

<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="{{ route('index') }}" class="brand-link">
        <img src="{{ asset('admin/vendor/adminlte/dist/img/equal.png') }}"
            alt="DTMS Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
        <strong class="brand-text font-weight-strong">DTMS</strong>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
        <!-- Sidebar user panel -->
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="{{ asset('admin/vendor/adminlte/dist/img/userM.jpg') }}"
                    class="img-circle elevation-2" alt="User Image">
            </div>
            <div class="info">
                <a href="#" class="d-block">
                    {{ auth()->user()->first_name ?? '' }}
                    {{ auth()->user()->middle_name ?? '' }}
                    {{ auth()->user()->last_name ?? '' }}
                </a>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="true">

                <li class="nav-item">
                    <a href="{{ route('documents.create') }}" data-toggle="modal" data-target="#modal-doc"
                        class="nav-link"
                        style="background-color: #C2E7FF; color: #000; padding: 15px 10px; border-radius: 20px; display: flex; align-items: center; width: 140px;">
                        <i class="nav-icon fas fa-pen" style="margin-right: 5px; color: #000;"></i>
                        <p style="margin: 0;">Create</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('index') }}"
                       class="nav-link {{ Route::currentRouteName() == 'index' ? 'active' : '' }}">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('employees.index') }}"
                       class="nav-link {{ in_array(Route::currentRouteName(), ['employees.index', 'employees.edit']) ? 'active' : '' }}">
                        <i class="nav-icon fas fa-user-tie"></i>
                        <p>Employee</p>
                        <span class="badge badge-primary">{{ $employeeCount }}</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('documents.index') }}"
                       class="nav-link {{ in_array(Route::currentRouteName(), ['documents.index', 'documents.edit']) ? 'active' : '' }}">
                        <i class="nav-icon fas fa-file-alt"></i>
                        <p>Documents</p>
                        <span class="badge">{{ $documentCount }}</span>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="{{ route('incoming.index') }}"
                       class="nav-link {{ in_array(Route::currentRouteName(), ['incoming.index', 'incoming.edit']) ? 'active' : '' }}">
                        <i class="nav-icon fas fa-arrow-right"></i>
                        <p>Incoming</p>
                        <span class="badge badge-warning">{{ $incomingCount }}</span>
                    </a>
                </li>

                <!-- ✅ New Accounts menu -->
             

                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-arrow-down"></i>
                        <p>Received</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-circle-notch"></i>
                        <p>Pending</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-arrow-left"></i>
                        <p>Outgoing</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-check-square"></i>
                        <p>My Documents</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-check-square"></i>
                        <p>Completed</p>
                    </a>
                </li>

                <li class="nav-item has-treeview">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-cogs"></i>
                        <p>
                            Settings
                            <i class="right fas fa-angle-left"></i>
                        </p>
                    </a>
                    @if(auth()->user()->role === 'admin')
                <li class="nav-item">
                    <a href="{{ route('register') }}"
                 class="nav-link {{ Route::currentRouteName() == 'register' ? 'active' : '' }}">
            <i class="nav-icon fas fa-user-plus"></i>
            <p>Register User</p>
             </a>
                 </li>
                @endif
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="fas fa-circle nav-icon"></i>
                                <p>Sections</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="fas fa-circle nav-icon"></i>
                                <p>Type</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="fas fa-circle nav-icon"></i>
                                <p>User roles</p>
                            </a>
                        </li>
                    </ul>
                </li>

            </ul>
        </nav>
    </div>
</aside>

@include('documents.create')
