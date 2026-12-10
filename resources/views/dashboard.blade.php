@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <h3 class="mb-4">Xoş gəldiniz, {{ auth()->user()->name }}!</h3>

    {{-- Statistika kartları --}}
       <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-primary-subtle text-primary"><i class="bi bi-files"></i></div>
                    <div>
                        <div class="text-muted small">Ümumi fayl sayı</div>
                        <div class="fs-3 fw-bold">{{ number_format($totalFiles) }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-warning-subtle text-warning"><i class="bi bi-folder-fill"></i></div>
                    <div>
                        <div class="text-muted small">Ümumi qovluq sayı</div>
                        <div class="fs-3 fw-bold">{{ number_format($totalFolders) }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm h-100">
                <div class="card-body d-flex align-items-center gap-3">
                    <div class="stat-icon bg-success-subtle text-success"><i class="bi bi-hdd-fill"></i></div>
                    <div>
                        <div class="text-muted small">İstifadə olunan yaddaş</div>
                        <div class="fs-3 fw-bold">{{ \App\Models\File::formatBytes($totalSize) }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        {{-- Son yüklənmiş fayllar --}}
        <div class="col-lg-8">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white fw-semibold">Son yüklənmiş fayllar</div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Ad</th>
                                <th>Qovluq</th>
                                <th>Ölçü</th>
                                <th>Tarix</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($recentFiles as $file)
                                <tr>
                                    <td>
                                        <a href="{{ route('files.show', $file) }}" class="text-decoration-none text-dark">
    <i class="bi {{ $file->icon[0] }} {{ $file->icon[1] }} me-1"></i> {{ $file->original_name }}
</a>
                                    </td>
                                    <td>
                                        @if ($file->folder)
                                            <a href="{{ route('folders.show', $file->folder) }}"
                                               class="text-decoration-none">{{ $file->folder->name }}</a>
                                        @else
                                            <span class="text-muted">Əsas qovluq</span>
                                        @endif
                                    </td>
                                    <td>{{ $file->formatted_size }}</td>
                                    <td>{{ $file->created_at->format('d.m.Y H:i') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-muted">Hələ fayl yüklənməyib.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Format statistikası --}}
        <div class="col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-header bg-white fw-semibold">Ən çox istifadə olunan formatlar</div>
                <ul class="list-group list-group-flush">
                    @forelse ($typeStats as $stat)
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            <span class="text-uppercase fw-semibold">{{ $stat->ext }}</span>
                            <span>
                                <span class="badge bg-primary rounded-pill">{{ $stat->total }} fayl</span>
                                <small class="text-muted ms-2">{{ \App\Models\File::formatBytes((int) $stat->size) }}</small>
                            </span>
                        </li>
                    @empty
                        <li class="list-group-item text-muted">Məlumat yoxdur.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>

    <div class="mt-4">
        <a href="{{ route('folders.index') }}" class="btn btn-primary">Fayllarıma keç</a>
    </div>
@endsection