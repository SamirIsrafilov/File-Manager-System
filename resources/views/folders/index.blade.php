@extends('layouts.app')

@section('title', $currentFolder?->name ?? 'Fayllarım')

@section('content')
    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb bg-white rounded-3 shadow-sm px-3 py-2">
            @if ($currentFolder)
                <li class="breadcrumb-item">
                    <a href="{{ route('folders.index') }}"><i class="bi bi-house-door-fill"></i> Əsas qovluq</a>
                </li>
                @foreach ($breadcrumbs as $crumb)
                    <li class="breadcrumb-item">
                        <a href="{{ route('folders.show', $crumb) }}">{{ $crumb->name }}</a>
                    </li>
                @endforeach
                <li class="breadcrumb-item active">{{ $currentFolder->name }}</li>
            @else
                <li class="breadcrumb-item active"><i class="bi bi-house-door-fill"></i> Əsas qovluq</li>
            @endif
        </ol>
    </nav>

    {{-- Validation xətaları --}}
    @if ($errors->any())
        <div class="alert alert-danger shadow-sm">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Yeni qovluq və fayl yükləmə --}}
    <div class="row g-3 mb-4">
        <div class="col-lg-5">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h6 class="mb-3"><i class="bi bi-folder-plus text-warning"></i> Yeni qovluq</h6>
                    <form method="POST" action="{{ route('folders.store') }}" class="input-group">
                        @csrf
                        <input type="hidden" name="parent_id" value="{{ $currentFolder?->id }}">
                        <input type="text" name="name" value="{{ old('name') }}"
                               class="form-control" placeholder="Qovluğun adı" required>
                        <button class="btn btn-primary">Yarat</button>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <h6 class="mb-3"><i class="bi bi-cloud-arrow-up-fill text-primary"></i> Fayl yüklə</h6>
                    <form method="POST" action="{{ route('files.store') }}" enctype="multipart/form-data"
                          class="input-group">
                        @csrf
                        <input type="hidden" name="folder_id" value="{{ $currentFolder?->id }}">
                        <input type="file" name="files[]" class="form-control" multiple required>
                        <button class="btn btn-primary">Yüklə</button>
                    </form>
                    <div class="form-text">
                        Maksimum 5 fayl, hər biri 10 MB-dək. PDF, DOC, DOCX, XLS, XLSX, JPG, JPEG, PNG, WEBP, TXT.
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Qovluqlar --}}
    <h6 class="text-muted text-uppercase mb-3">Qovluqlar ({{ $folders->count() }})</h6>

    <div class="row g-3 mb-4">
        @forelse ($folders as $folder)
            <div class="col-sm-6 col-lg-4 col-xl-3">
                <div class="card shadow-sm folder-card h-100">
                    <div class="card-body d-flex align-items-center justify-content-between">
                        <a href="{{ route('folders.show', $folder) }}"
                           class="folder-link d-flex align-items-center gap-2 text-truncate">
                            <i class="bi bi-folder-fill text-warning fs-3"></i>
                            <span class="fw-semibold text-truncate">{{ $folder->name }}</span>
                        </a>

                        <div class="dropdown">
                            <button class="btn btn-sm btn-light" data-bs-toggle="dropdown">
                                <i class="bi bi-three-dots-vertical"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <button class="dropdown-item" data-bs-toggle="modal"
                                            data-bs-target="#rename-folder-{{ $folder->id }}">
                                        <i class="bi bi-pencil"></i> Adı dəyiş
                                    </button>
                                </li>
                                <li>
                                    <form method="POST" action="{{ route('folders.destroy', $folder) }}"
                                          onsubmit="return confirm('Qovluq və içindəki hər şey silinəcək. Əminsiniz?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="dropdown-item text-danger">
                                            <i class="bi bi-trash"></i> Sil
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                {{-- Ad dəyişmə modalı --}}
                <div class="modal fade" id="rename-folder-{{ $folder->id }}" tabindex="-1">
                    <div class="modal-dialog modal-dialog-centered">
                        <form method="POST" action="{{ route('folders.update', $folder) }}" class="modal-content">
                            @csrf
                            @method('PATCH')
                            <div class="modal-header">
                                <h6 class="modal-title">Qovluğun adını dəyiş</h6>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <input type="text" name="name" value="{{ $folder->name }}"
                                       class="form-control" required>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Ləğv et</button>
                                <button class="btn btn-success">Yadda saxla</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="text-center text-muted py-4 bg-white rounded-3 shadow-sm">
                    <i class="bi bi-folder2-open fs-1"></i>
                    <div>Bu qovluqda alt qovluq yoxdur.</div>
                </div>
            </div>
        @endforelse
    </div>

    {{-- Axtarış və filter --}}
    <h6 class="text-muted text-uppercase mb-3">Fayllar ({{ $files->total() }})</h6>

    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <form method="GET"
                  action="{{ $currentFolder ? route('folders.show', $currentFolder) : route('folders.index') }}"
                  class="row g-2">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                        <input type="text" name="search" value="{{ request('search') }}"
                               class="form-control" placeholder="Fayl adına görə axtar...">
                    </div>
                </div>

                <div class="col-md-3">
                    <select name="type" class="form-select">
                        <option value="">Bütün formatlar</option>
                        @foreach (\App\Models\File::FILTER_TYPES as $type)
                            <option value="{{ $type }}" @selected(request('type') === $type)>
                                {{ strtoupper($type) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <select name="sort" class="form-select">
                        @foreach (\App\Models\File::SORTS as $value => $label)
                            <option value="{{ $value }}" @selected(request('sort', 'newest') === $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2 d-flex gap-2">
                    <button class="btn btn-primary w-100">Axtar</button>
                    <a href="{{ $currentFolder ? route('folders.show', $currentFolder) : route('folders.index') }}"
                       class="btn btn-outline-secondary" title="Sıfırla"><i class="bi bi-x-lg"></i></a>
                </div>
            </form>
        </div>
    </div>

    {{-- Fayl siyahısı --}}
    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Ad</th>
                        <th>Format</th>
                        <th>Ölçü</th>
                        <th>Tarix</th>
                        <th class="text-end">Əməliyyat</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($files as $file)
                        <tr>
                            <td>
                                <a href="{{ route('files.show', $file) }}"
                                   class="text-decoration-none text-dark d-flex align-items-center gap-2">
                                    <i class="bi {{ $file->icon[0] }} {{ $file->icon[1] }} file-icon"></i>
                                    <span>{{ $file->original_name }}</span>
                                </a>
                            </td>
                            <td><span class="badge text-bg-light text-uppercase">{{ $file->extension }}</span></td>
                            <td>{{ $file->formatted_size }}</td>
                            <td class="text-muted">{{ $file->created_at->format('d.m.Y H:i') }}</td>
                            <td>
                                <div class="d-flex gap-1 justify-content-end">
                                    <a href="{{ route('files.download', $file) }}"
                                       class="btn btn-outline-primary btn-sm" title="Yüklə">
                                        <i class="bi bi-download"></i>
                                    </a>
                                    <button class="btn btn-outline-secondary btn-sm" title="Adı dəyiş"
                                            data-bs-toggle="modal"
                                            data-bs-target="#rename-file-{{ $file->id }}">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form method="POST" action="{{ route('files.destroy', $file) }}"
                                          onsubmit="return confirm('Fayl silinəcək. Əminsiniz?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-outline-danger btn-sm" title="Sil">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>

                                {{-- Ad dəyişmə modalı --}}
                                <div class="modal fade text-start" id="rename-file-{{ $file->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-dialog-centered">
                                        <form method="POST" action="{{ route('files.update', $file) }}"
                                              class="modal-content">
                                            @csrf
                                            @method('PATCH')
                                            <div class="modal-header">
                                                <h6 class="modal-title">Faylın adını dəyiş</h6>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="input-group">
                                                    <input type="text" name="name" class="form-control" required
                                                           value="{{ pathinfo($file->original_name, PATHINFO_FILENAME) }}">
                                                    <span class="input-group-text">.{{ $file->extension }}</span>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-light"
                                                        data-bs-dismiss="modal">Ləğv et</button>
                                                <button class="btn btn-success">Yadda saxla</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-5">
                                <i class="bi bi-file-earmark-x fs-1"></i>
                                <div>
                                    {{ request()->hasAny(['search', 'type']) ? 'Axtarışa uyğun fayl tapılmadı.' : 'Bu qovluqda fayl yoxdur.' }}
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($files->hasPages())
            <div class="card-footer bg-white">
                {{ $files->links() }}
            </div>
        @endif
    </div>
@endsection