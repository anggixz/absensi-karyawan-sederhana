<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Absensi Karyawan Outsourcing</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@7.3.1/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<nav class="navbar navbar-dark bg-primary shadow-sm mb-4">
    <div class="container">
        <span class="navbar-brand fw-semibold mb-0">
            <i class="fa-solid fa-clipboard-user me-2"></i>Absensi Karyawan OS
        </span>
        <span class="text-white small">
            <i class="fa-regular fa-calendar me-1"></i>{{ now()->format('d M Y') }}
        </span>
    </div>
</nav>

<div class="container pb-5">

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-triangle-exclamation me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fa-solid fa-triangle-exclamation me-2"></i>{{ $errors->first() }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    @endif

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white fw-semibold">
            <i class="fa-solid fa-clock me-2 text-primary"></i>Catat Kehadiran
        </div>
        <div class="card-body">
            <form method="POST">
                @csrf
                <div class="row g-3 align-items-end">
                    <div class="col-12 col-md-6">
                        <label for="employee_id" class="form-label fw-medium">Pilih Karyawan</label>
                        <select name="employee_id" id="employee_id" class="form-select form-select-lg" required>
                            <option value="">-- Pilih Karyawan & Site --</option>
                            @foreach ($employees as $employee)
                                <option value="{{ $employee->id }}" @selected(old('employee_id') == $employee->id)>
                                    [{{ $employee->employee_code }}] {{ $employee->full_name }} ({{ $employee->site }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12 col-sm-6 col-md-3 d-grid">
                        <button type="submit" formaction="{{ route('attendance.clock-in') }}" class="btn btn-success btn-lg">
                            <i class="fa-solid fa-right-to-bracket me-2"></i>Absen Masuk
                        </button>
                    </div>
                    <div class="col-12 col-sm-6 col-md-3 d-grid">
                        <button type="submit" formaction="{{ route('attendance.clock-out') }}" class="btn btn-warning btn-lg text-dark">
                            <i class="fa-solid fa-right-from-bracket me-2"></i>Absen Pulang
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white fw-semibold">
            <i class="fa-solid fa-list-check me-2 text-primary"></i>Riwayat & Rekap Absensi
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('attendance.index') }}" class="row g-2 align-items-end mb-3">
                <div class="col-12 col-sm-4 col-md-3">
                    <label for="date" class="form-label small text-muted mb-1">Tanggal</label>
                    <input type="date" name="date" id="date" class="form-control" value="{{ request('date') }}">
                </div>
                <div class="col-12 col-sm-4 col-md-4">
                    <label for="site" class="form-label small text-muted mb-1">Site Penempatan</label>
                    <select name="site" id="site" class="form-select">
                        <option value="">Semua Site</option>
                        @foreach ($sites as $site)
                            <option value="{{ $site }}" @selected(request('site') === $site)>{{ $site }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-6 col-sm-2 col-md-2 d-grid">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-filter me-1"></i>Filter
                    </button>
                </div>
                <div class="col-6 col-sm-2 col-md-2 d-grid">
                    <a href="{{ route('attendance.index') }}" class="btn btn-outline-secondary">
                        <i class="fa-solid fa-rotate-left me-1"></i>Reset
                    </a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Nama</th>
                            <th>Site</th>
                            <th>Tanggal</th>
                            <th>Jam Masuk</th>
                            <th>Jam Pulang</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($attendances as $index => $attendance)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <div class="fw-medium">{{ $attendance->employee->full_name }}</div>
                                    <small class="text-muted">{{ $attendance->employee->employee_code }}</small>
                                </td>
                                <td>{{ $attendance->employee->site }}</td>
                                <td>{{ $attendance->attendance_date->format('d M Y') }}</td>
                                <td>{{ $attendance->clock_in ?? '-' }}</td>
                                <td>{{ $attendance->clock_out ?? '-' }}</td>
                                <td>
                                    @if ($attendance->clock_in && $attendance->clock_out)
                                        <span class="badge text-bg-success">Lengkap</span>
                                    @else
                                        <span class="badge text-bg-warning text-dark">Belum Pulang</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    <i class="fa-regular fa-folder-open me-1"></i>Belum ada data absensi.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white fw-semibold">
            <i class="fa-solid fa-users me-2 text-primary"></i>Daftar Karyawan OS ({{ $employees->count() }})
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm table-bordered table-striped align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">ID Karyawan</th>
                            <th>Nama Lengkap</th>
                            <th>Site Penempatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($employees as $employee)
                            <tr>
                                <td class="ps-3 fw-medium">{{ $employee->employee_code }}</td>
                                <td>{{ $employee->full_name }}</td>
                                <td>{{ $employee->site }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<!-- Made with <3 by Anggixz -->