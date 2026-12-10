@extends('layouts.app')

@section('title', $currentFolder?->name ?? 'Fayllarım')

@section('content')
    {{-- Breadcrumb --}}
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            @if ($currentFolder)
                <li class="breadcrumb-item"><a href="{{ route('folders.index') }}">Əsas qovluq</a></li>
                @foreach ($breadcrumbs as $crumb)
                    <li class="breadcrumb-item">
                        <a href="{{ route('folders.show', $crumb) }}">{{ $crumb->name }}</a>
                    </li>
                @endforeach
                <li class="breadcrumb-item active">{{ $currentFolder->name }}</li>
            @else
                <li class="breadcrumb-item active">Əsas qovluq</li>
            @endif
        </ol>
    </nav>

    {{-- Validation xətaları --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Yeni qovluq --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="POST" action="{{ route('folders.store') }}" class="row g-2">
                @csrf
                <input type="hidden" name="parent_id" value="{{ $currentFolder?->id }}">

                <div class="col">
                    <input type="text" name="name" value="{{ old('name') }}" class="form-control"
                        placeholder="Yeni qovluğun adı" required>
                </div>
                <div class="col-auto">
                    <button class="btn btn-primary">+ Qovluq yarat</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Qovluq siyahısı --}}
    <div class="card shadow-sm">
        <ul class="list-group list-group-flush">
            @forelse ($folders as $folder)
                <li class="list-group-item">
                    <div class="d-flex align-items-center justify-content-between">
                        <a href="{{ route('folders.show', $folder) }}" class="text-decoration-none fw-semibold">
                            📁 {{ $folder->name }}
                        </a>

                        <div class="d-flex gap-2">
                            <button class="btn btn-outline-secondary btn-sm" type="button" data-bs-toggle="collapse"
                                data-bs-target="#rename-{{ $folder->id }}">
                                Adı dəyiş
                            </button>

                            <form method="POST" action="{{ route('folders.destroy', $folder) }}"
                                onsubmit="return confirm('Qovluq və içindəki hər şey silinəcək. Əminsiniz?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-outline-danger btn-sm">Sil</button>
                            </form>
                        </div>
                    </div>

                    <div class="collapse mt-2" id="rename-{{ $folder->id }}">
                        <form method="POST" action="{{ route('folders.update', $folder) }}" class="row g-2">
                            @csrf
                            @method('PATCH')
                            <div class="col">
                                <input type="text" name="name" value="{{ $folder->name }}"
                                    class="form-control form-control-sm" required>
                            </div>
                            <div class="col-auto">
                                <button class="btn btn-success btn-sm">Yadda saxla</button>
                            </div>
                        </form>
                    </div>
                </li>
            @empty
                <li class="list-group-item text-muted">Bu qovluq boşdur.</li>
            @endforelse
        </ul>
    </div>
    {{-- Fayl yükləmə --}}
    <div class="card shadow-sm my-4">
        <div class="card-body">
            <form method="POST" action="{{ route('files.store') }}" enctype="multipart/form-data" class="row g-2">
                @csrf
                <input type="hidden" name="folder_id" value="{{ $currentFolder?->id }}">

                <div class="col">
                    <input type="file" name="files[]" class="form-control" multiple required>
                    <div class="form-text">
                        Maksimum 5 fayl, hər biri 10 MB-dək.
                        Formatlar: PDF, DOC, DOCX, XLS, XLSX, JPG, JPEG, PNG, WEBP, TXT.
                    </div>
                </div>
                <div class="col-auto">
                    <button class="btn btn-primary">Yüklə</button>
                </div>
            </form>
        </div>
    </div>
    {{-- Axtarış və filter --}}
    <div class="card shadow-sm mb-3">
        <div class="card-body">
            <form method="GET"
                action="{{ $currentFolder ? route('folders.show', $currentFolder) : route('folders.index') }}"
                class="row g-2">
                <div class="col-md-4">
                    <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                        placeholder="Fayl adına görə axtar...">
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
                        class="btn btn-outline-secondary">Sıfırla</a>
                </div>
            </form>
        </div>
    </div>

    {{-- Fayl siyahısı --}}
    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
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
                                <a href="{{ route('files.show', $file) }}" class="text-decoration-none">
                                    📄 {{ $file->original_name }}
                                </a>
                            </td>
                            <td class="text-uppercase">{{ $file->extension }}</td>
                            <td>{{ $file->formatted_size }}</td>
                            <td>{{ $file->created_at->format('d.m.Y H:i') }}</td>
                            <td>
                                <div class="d-flex gap-2 justify-content-end">
                                    <a href="{{ route('files.download', $file) }}"
                                        class="btn btn-outline-primary btn-sm">Yüklə</a>

                                    <button class="btn btn-outline-secondary btn-sm" type="button"
                                        data-bs-toggle="collapse" data-bs-target="#rename-file-{{ $file->id }}">
                                        Adı dəyiş
                                    </button>

                                    <form method="POST" action="{{ route('files.destroy', $file) }}"
                                        onsubmit="return confirm('Fayl silinəcək. Əminsiniz?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-outline-danger btn-sm">Sil</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <tr class="collapse" id="rename-file-{{ $file->id }}">
                            <td colspan="5">
                                <form method="POST" action="{{ route('files.update', $file) }}" class="row g-2">
                                    @csrf
                                    @method('PATCH')
                                    <div class="col">
                                        <div class="input-group input-group-sm">
                                            <input type="text" name="name" class="form-control" required
                                                value="{{ pathinfo($file->original_name, PATHINFO_FILENAME) }}">
                                            <span class="input-group-text">.{{ $file->extension }}</span>
                                        </div>
                                    </div>
                                    <div class="col-auto">
                                        <button class="btn btn-success btn-sm">Yadda saxla</button>
                                    </div>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-muted">
                                {{ request()->hasAny(['search', 'type']) ? 'Axtarışa uyğun fayl tapılmadı.' : 'Bu qovluqda fayl yoxdur.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($files->hasPages())
            <div class="card-footer">
                {{ $files->links() }}
            </div>
        @endif
    </div>
@endsection
