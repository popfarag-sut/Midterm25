<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Library Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        /* Color Palette */
        :root {
            --primary-dark: #1b5e3f;
            --primary: #2d8659;
            --primary-light: #4aa876;
            --accent: #1e88e5;
            --accent-light: #42a5f5;
            --success: #43a047;
            --warning: #f39c12;
            --danger: #e74c3c;
            --dark-navy: #0f1b2e;
            --slate-gray: #2c3e50;
        }
        
        body { background-color: #ecf0f1; }
        
        /* Modern Sticky Navbar Styling */
        nav.navbar { 
            background: rgba(15, 27, 46, 0.95);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            box-shadow: 0 8px 32px rgba(30, 136, 229, 0.15);
            padding: 0.6rem 2.5rem !important;
            border-bottom: 3px solid var(--accent);
            position: sticky;
            top: 0;
            z-index: 1000;
            overflow: hidden;
        }
        
        nav.navbar::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(30, 136, 229, 0.15), transparent);
            transition: left 0.6s ease;
        }
        
        nav.navbar:hover::before {
            left: 100%;
        }
        
        nav.navbar .container-fluid {
            display: flex;
            align-items: center;
            gap: 1.5rem;
        }
        
        nav.navbar .navbar-brand { 
            color: white !important; 
            font-size: 1.3rem;
            font-weight: 800;
            letter-spacing: 0.8px;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            z-index: 1;
            white-space: nowrap;
            margin-bottom: 0;
            display: flex;
            align-items: center;
            gap: 0.7rem;
        }
        
        nav.navbar .navbar-brand:hover { 
            color: var(--accent-light);
            text-shadow: 0 0 20px rgba(66, 165, 245, 0.5);
            transform: scale(1.05);
        }
        
        nav.navbar .navbar-brand i {
            font-size: 1.6rem;
            animation: iconPulse 2s ease-in-out infinite;
        }
        
        @keyframes iconPulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.1); }
        }
        
        nav.navbar .badge-role-nav { 
            background: linear-gradient(135deg, var(--accent) 0%, var(--accent-light) 100%);
            font-weight: 700;
            padding: 0.35rem 0.75rem;
            border-radius: 50px;
            font-size: 0.7rem;
            animation: gradientShift 3s ease infinite;
            letter-spacing: 0.3px;
            text-transform: uppercase;
        }
        
        @keyframes gradientShift {
            0%, 100% { box-shadow: 0 0 12px rgba(30, 136, 229, 0.4); }
            50% { box-shadow: 0 0 24px rgba(66, 165, 245, 0.7); }
        }
        
        nav.navbar .btn-outline-light {
            border: 2px solid white;
            transition: all 0.3s ease;
            font-weight: 700;
            padding: 0.35rem 0.8rem;
            font-size: 0.85rem;
            letter-spacing: 0.3px;
        }
        
        nav.navbar .btn-outline-light:hover {
            background: var(--accent);
            border-color: var(--accent);
            box-shadow: 0 4px 15px rgba(30, 136, 229, 0.5);
            transform: translateY(-2px);
        }
        
        nav.navbar .btn-light {
            background: white;
            color: var(--dark-navy);
            font-weight: 700;
            border: none;
            transition: all 0.3s ease;
            padding: 0.35rem 0.8rem;
            font-size: 0.85rem;
            letter-spacing: 0.3px;
        }
        
        nav.navbar .btn-light:hover {
            background: var(--accent-light);
            color: white;
            box-shadow: 0 4px 15px rgba(66, 165, 245, 0.5);
            transform: translateY(-2px);
        }
        
        nav.navbar .d-flex.align-items-center {
            position: relative;
            z-index: 1;
        }
        
        nav.navbar .text-white {
            transition: all 0.3s ease;
        }
        
        nav.navbar .navbar-toggler {
            transition: all 0.3s ease;
        }
        
        nav.navbar .navbar-toggler:hover {
            opacity: 0.8;
        }
        
        .sidebar { min-height: calc(100vh - 56px); background: var(--primary-dark); color: white; }
        .sidebar a { color: #ffffff; text-decoration: none; display: block; padding: 10px 20px; transition: all 0.3s ease; }
        .sidebar a:hover, .sidebar a.active { background: var(--primary); color: white; border-left: 4px solid var(--accent); padding-left: 16px; }
        .badge-role { font-size: 0.75rem; background-color: var(--accent) !important; }
        .card { border: none; box-shadow: 0 2px 8px rgba(45, 134, 89, 0.15); border-radius: 12px; }
        .btn-primary { background: var(--primary); border-color: var(--primary); }
        .btn-primary:hover { background: var(--primary-dark); border-color: var(--primary-dark); }
        .btn-outline-light:hover { background: var(--accent); border-color: var(--accent); }
        .table th { background: var(--primary); color: white; border: none; }
        .available-badge { background: var(--success); color: white; padding: 3px 10px; border-radius: 20px; font-size: 0.8rem; }
        .unavailable-badge { background: #95a5a6; color: white; padding: 3px 10px; border-radius: 20px; font-size: 0.8rem; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container-fluid">
        <a class="navbar-brand" href="{{ route('home') }}">
            <i class="bi bi-book-fill"></i>
            <span>Library</span>
        </a>
        
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarContent" style="color: white;">
            <span class="navbar-toggler-icon"></span>
        </button>
        
        <div class="collapse navbar-collapse" id="navbarContent">
            <div class="ms-auto">
                @auth
                <div class="d-flex align-items-center gap-3 flex-wrap">
                    <!-- User Info -->
                    <div class="d-flex align-items-center gap-2 text-white">
                        <div class="d-flex align-items-center" style="gap: 0.5rem;">
                            <i class="bi bi-person-fill" style="font-size: 1.3rem;"></i>
                            <div style="line-height: 1.2;">
                                <div style="font-weight: 700; font-size: 0.9rem;">{{ auth()->user()->name }}</div>
                                <span class="badge badge-role-nav">{{ auth()->user()->role }}</span>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Logout Button -->
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm">
                            <i class="bi bi-box-arrow-right"></i>
                            <span class="d-none d-sm-inline ms-1">Logout</span>
                        </button>
                    </form>
                </div>
                @else
                <div class="d-flex gap-2">
                    <a href="{{ route('login') }}" class="btn btn-outline-light btn-sm fw-bold">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Login
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-light btn-sm fw-bold">
                        <i class="bi bi-person-plus me-1"></i>Register
                    </a>
                </div>
                @endauth
            </div>
        </div>
    </div>
</nav>

<div class="container-fluid">
    <div class="row">
        @auth
        <div class="col-md-2 sidebar py-3">
            <div class="px-3 mb-3 text-white-50 small text-uppercase fw-bold">Navigation</div>

            <a href="{{ route('books.index') }}" class="{{ request()->routeIs('books.index') ? 'active' : '' }}">
                <i class="bi bi-journal-text me-2"></i> Book library
            </a>

            @if(auth()->user()->isMember())
            <a href="{{ route('member.profile') }}" class="{{ request()->routeIs('member.profile') ? 'active' : '' }}">
                <i class="bi bi-person me-2"></i> My Profile
            </a>
            @endif

            @if(auth()->user()->isAdmin() || auth()->user()->isLibrarian())
            <div class="px-3 mt-3 mb-1 text-white-50 small text-uppercase fw-bold">Management</div>
            <a href="{{ route('books.create') }}" class="{{ request()->routeIs('books.create') ? 'active' : '' }}">
                <i class="bi bi-plus-circle me-2"></i> Add Book
            </a>
            <a href="{{ route('members') }}" class="{{ request()->routeIs('members') ? 'active' : '' }}">
                <i class="bi bi-people me-2"></i> Members
            </a>
            @endif

            @if(auth()->user()->isAdmin())
            <div class="px-3 mt-3 mb-1 text-white-50 small text-uppercase fw-bold">Admin</div>
            <a href="{{ route('admin.roles') }}" class="{{ request()->routeIs('admin.roles') ? 'active' : '' }}">
                <i class="bi bi-shield-check me-2"></i> Roles and Permissions
            </a>
            <a href="{{ route('admin.librarian.create') }}" class="{{ request()->routeIs('admin.librarian.create') ? 'active' : '' }}">
                <i class="bi bi-person-plus me-2"></i> Create Librarian
            </a>
            @endif
        </div>
        @endauth

        <div class="{{ auth()->check() ? 'col-md-10' : 'col-12' }} py-4 px-4">
            @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-triangle me-2"></i>{{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            @yield('content')
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
