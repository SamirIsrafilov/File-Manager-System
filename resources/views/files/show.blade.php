@extends('layouts.app')

@section('title', $file->original_name)

@section('content')
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('folders.index') }}">Əsas qovluq</a></li>
            @if ($file->folder)
                <li class="breadcrumb-item">
                    <a href="{{ route('folders.show', $file->folder) }}">{{ $file->folder->name }}</a>
                </li>
            @endif
            <li class="breadcrumb-item active">{{ $file->original_name }}</li>
        </ol>
    </nav>

    <div class="card shadow-sm">
        <div class="card-body">
            <h4 class="mb-4">📄 {{ $file->original_name }}</h4>

            <dl class="row mb-4">
                <dt class="col-sm-3">Orijinal ad</dt>
                <dd class="col-sm-9">{{ $file->original_name }}</dd>

                <dt class="col-sm-3">Saxlanılan ad</dt>
                <dd class="col-sm-9">{{ $file->stored_name }}</dd>

                <dt class="col-sm-3">Fayl yolu</dt>
                <dd class="col-sm-9">{{ $file->path }}</dd>

                <dt class="col-sm-3">MIME tipi</dt>
                <dd class="col-sm-9">{{ $file->mime_type }}</dd>

                <dt class="col-sm-3">Format</dt>
                <dd class="col-sm-9 text-uppercase">{{ $file->extension }}</dd>

                <dt class="col-sm-3">Ölçü</dt>
                <dd class="col-sm-9">{{ $file->formatted_size }} ({{ number_format($file->size) }} bayt)</dd>

                <dt class="col-sm-3">Qovluq</dt>
                <dd class="col-sm-9">{{ $file->folder?->name ?? 'Əsas qovluq' }}</dd>

                <dt class="col-sm-3">Yüklənmə tarixi</dt>
                <dd class="col-sm-9">{{ $file->created_at->format('d.m.Y H:i') }}</dd>
            </dl>

            <div class="d-flex gap-2">
                <a href="{{ route('files.download', $file) }}" class="btn btn-primary">Yüklə</a>

                <a href="{{ $file->folder ? route('folders.show', $file->folder) : route('folders.index') }}"
                   class="btn btn-outline-secondary">Geri</a>

                <form method="POST" action="{{ route('files.destroy', $file) }}"
                      onsubmit="return confirm('Fayl silinəcək. Əminsiniz?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-outline-danger">Sil</button>
                </form>
            </div>
        </div>
    </div>
@endsection