<?php

namespace App\Http\Controllers;

use App\Http\Requests\FileFilterRequest;
use App\Http\Requests\StoreFolderRequest;
use App\Http\Requests\UpdateFolderRequest;
use App\Models\File;
use App\Models\Folder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;




class FolderController extends Controller
{

    public function index(FileFilterRequest $request): View
    {
        $user = $request->user();


        return view('folders.index', [
            'currentFolder' => null,
            'breadcrumbs' => collect(),
            'folders' => $user->folders()->whereNull('parent_id')->orderBy('name')->get(),
            'files' => $user->files()
                ->whereNull('folder_id')
                ->filter($request->validated())
                ->paginate(10)
                ->withQueryString(),
        ]);
    }

    //Qovluqun daxiline daxil olmaq

    public function show(FileFilterRequest $request, Folder $folder): View
    {
        $this->authorize('view', $folder);

        return view('folders.index', [
            'currentFolder' => $folder,
            'breadcrumbs' => $folder->ancestors(),
            'folders' => $folder->children()->orderBy('name')->get(),
            'files' => $folder->files()
                ->filter($request->validated())
                ->paginate(10)
                ->withQueryString(),
        ]);
    }

    public function store(StoreFolderRequest $request): RedirectResponse
    {
        $folder = $request->user()->folders()->create($request->validated());

        return $this->redirectToFolder($folder->parent_id)
            ->with('success', 'Qovluq yaradıldı.');
    }


    public function update(UpdateFolderRequest $request, Folder $folder): RedirectResponse
    {
        $this->authorize('update', $folder);
        $folder->update($request->validated());
        return back()->with('success', 'Qovluğun adı dəyişdirildi.');
    }

    public function destroy(Folder $folder): RedirectResponse
    {
        $this->authorize('delete', $folder);

        $parentId = $folder->parent_id;
    


        //1) Qovluq ve butun alt qovluqlardaki fayllarin yollari

        $paths = File::whereIn('folder_id', $folder->descendantIds())
            ->pluck('path')
            ->all();

        //2) evvel database (cascade), sonra disk

          $folder->delete();
        Storage::disk(File::DISK)->delete($paths);

        return $this->redirectToFolder($parentId)
            ->with('success', 'Qovluq silindi.');
    }
    public function descendantIds(): array
    {
        $ids = [$this->getKey()];
        $current = [$this->getKey()];

        while ($current) {
            $current = Folder::whereIn('parent_id', $current)->pluck('id')->all();
            $ids = array_merge($ids, $current);
        }

        return $ids;
    }
}
