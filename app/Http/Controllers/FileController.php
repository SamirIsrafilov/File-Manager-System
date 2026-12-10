<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\StoreFileRequest;
use App\Http\Requests\UpdateFileRequest;
use App\Models\File;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Filesystem\FilesystemAdapter;
use Throwable;

class FileController extends Controller
{
    public function store(StoreFileRequest $request): RedirectResponse
    {
        $user = $request->user();
        $folderId = $request->validated('folder_id'); // bosdursa NULL (esas qovluq)
        $storedPaths = [];

        try {
            DB::transaction(function () use ($request, $user, $folderId, &$storedPaths) {
                foreach ($request->file('files') as $uploaded) {
                    // uzanti faylin real mezmunundan teyin olunur (validation-dan kecib)

                    $extension = $uploaded->guessExtension();
                    $storedName = Str::uuid() . '.' . $extension;
                    $mimeType = $uploaded->getMimeType();
                    $size = $uploaded->getSize();

                    // yol yalniz server terefindeki deyerlerden qurulur

                    $path = $uploaded->storeAs("users/{$user->id}", $storedName, File::DISK);
                    $storedPaths[] = $path;

                    $user->files()->create([
                        'folder_id' => $folderId,
                        'original_name' => $uploaded->getClientOriginalName(),
                        'stored_name' => $storedName,
                        'path' => $path,
                        'mime_type' => $mimeType,
                        'extension' => $extension,
                        'size' => $size,
                    ]);
                }
            });
        } catch (Throwable $e) {
            // xeta olsa artiq diske yazilmis fayllar temizlenir

            Storage::disk(File::DISK)->delete($storedPaths);
            throw $e;
        }

        return $this->redirectToFolder($folderId)
            ->with('success', count($storedPaths) . ' fayl yükləndi.');
    }

    public function show(File $file): View
    {
        $this->authorize('view', $file);
        $file->load('folder');
        return view('files.show', ['file' => $file]);
    }


    public function download(File $file): StreamedResponse
    {
        $this->authorize('view', $file);

         /** @var FilesystemAdapter $disk */
        $disk = Storage::disk(File::DISK);
        abort_unless($disk->exists($file->path), 404, 'Fayl diskde tapilmadi.');
        return $disk->download($file->path, $file->original_name);
    }


    public function update(UpdateFileRequest $request, File $file): RedirectResponse
    {
        $file->update([
            'original_name' => $request->validated('name') . '.' . $file->extension,
        ]);
        return back()->with('success', 'Faylın adı dəyişdirildi.');
    }


    public function destroy(File $file): RedirectResponse
    {
        $this->authorize('delete', $file);

        $folderId = $file->folder_id;
        $file->delete(); //File modelindeki event diskden de silir

        return $this->redirectToFolder($folderId)
            ->with('success', 'Fayl silindi.');
    }
}
