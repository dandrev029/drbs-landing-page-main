<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Website Settings - DRBS Admin</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Inter', sans-serif;
        }
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 12px 20px;
            margin: 5px 0;
            border-radius: 8px;
            transition: all 0.3s ease;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: rgba(255, 255, 255, 0.2);
            color: white;
        }
        .form-check-input:checked {
            background-color: #10b981;
            border-color: #10b981;
        }
        .card:hover {
            transform: translateY(-2px);
            transition: transform 0.2s;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar p-0">
                <div class="p-4">
                    <h4 class="mb-4 d-flex align-items-center">
                        <img src="{{ asset('images/drbs-logo-small.png') }}" alt="DRBS Logo" style="height: 32px; width: 32px; object-fit: contain;" class="me-2" onerror="this.style.display='none'; this.nextElementSibling.style.display='inline';">
                        <i class="bi bi-wifi me-2" style="display: none;"></i>
                        <span>DRBS Admin</span>
                    </h4>
                    <nav class="nav flex-column">
                        <a class="nav-link" href="{{ route('admin.dashboard') }}">
                            <i class="bi bi-speedometer2 me-2"></i>Dashboard
                        </a>
                        <a class="nav-link" href="{{ route('admin.tickets') }}">
                            <i class="bi bi-ticket-perforated me-2"></i>Tickets
                        </a>
                        <a class="nav-link" href="{{ route('admin.registrations') }}">
                            <i class="bi bi-person-plus me-2"></i>Registrations
                        </a>
                        <a class="nav-link active" href="{{ route('admin.settings') }}">
                            <i class="bi bi-gear-fill me-2"></i>Settings
                        </a>
                        <hr class="text-white-50">
                        <a class="nav-link" href="{{ route('home') }}" target="_blank">
                            <i class="bi bi-house me-2"></i>View Website
                        </a>
                        <form method="POST" action="{{ route('admin.logout') }}" class="mt-2">
                            @csrf
                            <button type="submit" class="nav-link w-100 text-start border-0 bg-transparent" style="cursor: pointer;">
                                <i class="bi bi-box-arrow-right me-2"></i>Logout
                            </button>
                        </form>
                    </nav>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="mb-0"><i class="bi bi-gear-fill me-2"></i>Website Settings</h2>
                </div>

                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                <form action="{{ route('admin.settings.update') }}" method="POST">
                    @csrf
                    @method('PUT')

                    @foreach($settings as $group => $groupSettings)
                    <div class="mb-5">
                        <h5 class="text-uppercase text-muted mb-3 pb-2 border-bottom">
                            <i class="bi bi-{{ $group === 'homepage' ? 'house' : ($group === 'maintenance' ? 'tools' : 'gear') }} me-2"></i>
                            {{ ucfirst($group) }} Settings
                        </h5>

                        <div class="row">
                            @foreach($groupSettings as $setting)
                            <div class="col-md-6 mb-4">
                                <div class="card h-100 border-0 shadow-sm">
                                    <div class="card-body">
                                        <label for="setting_{{ $setting->key }}" class="form-label fw-bold">
                                            {{ $setting->label }}
                                        </label>
                                        
                                        @if($setting->description)
                                        <p class="text-muted small mb-3">{{ $setting->description }}</p>
                                        @endif

                                        @if($setting->type === 'boolean')
                                            <div class="form-check form-switch">
                                                <input 
                                                    type="checkbox" 
                                                    class="form-check-input" 
                                                    id="setting_{{ $setting->key }}"
                                                    name="settings[{{ $setting->key }}]"
                                                    value="1"
                                                    {{ $setting->value ? 'checked' : '' }}
                                                >
                                                <label class="form-check-label" for="setting_{{ $setting->key }}">
                                                    {{ $setting->value ? 'Enabled' : 'Disabled' }}
                                                </label>
                                            </div>
                                        @elseif($setting->type === 'textarea')
                                            <textarea 
                                                class="form-control" 
                                                id="setting_{{ $setting->key }}"
                                                name="settings[{{ $setting->key }}]"
                                                rows="3"
                                                required
                                            >{{ $setting->value }}</textarea>
                                        @elseif($setting->type === 'number')
                                            <input 
                                                type="number" 
                                                class="form-control" 
                                                id="setting_{{ $setting->key }}"
                                                name="settings[{{ $setting->key }}]"
                                                value="{{ $setting->value }}"
                                                step="0.1"
                                                required
                                            >
                                        @else
                                            <input 
                                                type="text" 
                                                class="form-control" 
                                                id="setting_{{ $setting->key }}"
                                                name="settings[{{ $setting->key }}]"
                                                value="{{ $setting->value }}"
                                                required
                                            >
                                        @endif
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                    @endforeach

                    <div class="d-flex justify-content-end gap-2">
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                            <i class="bi bi-x-circle me-2"></i>Cancel
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Save Settings
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
