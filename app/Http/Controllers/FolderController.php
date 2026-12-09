<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreFolderRequest;
use App\Http\Requests\UpdateFolderRequest;
use App\Models\Folder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;




class FolderController extends Controller
{
    
public function index(Request $request): View{
    $folders=$request->user()
    ->folders()
    ->whereNull('parent_id')
    ->orderBy('name')
    ->get();


    return view('folders.index',[
        'currentFolder'=>null,
        'breadcrumbs'=>collect(),
        'folders'=>$folders,
    ]);
}

//Qovluqun daxiline daxil olmaq

public function show(Folder $folder):View{
    $this->authorize('view', $folder);

    return view('folders.index',[
        'currentFolder'=>$folder,
        'breadcrumbs'=>$folder->ancestors(),
        'folders'=>$folder->children()->orderBy('name')->get(),
    ]);

}

public function store(StoreFolderRequest $request): RedirectResponse{
    $folder=$request->user()->folders()->create($request->validated());

    return $this->redirectToParent($folder->parent_id)
    ->with('success', 'Qovluq yaradıldı.');
}


public function update(UpdateFolderRequest $request, Folder $folder): RedirectResponse{
    $this->authorize('update', $folder);
    $folder->update($request->validated());
    return back()->with('success','Qovluğun adı dəyişdirildi.');
}

public function destroy(Folder $folder): RedirectResponse{
    $this->authorize('delete', $folder);

    $parentId=$folder->parent_id;
    $folder->delete();

    return $this->redirectToParent($parentId)
    ->with('success','Qovluq silindi.');
}

private function redirectToParent(?int $parentId):RedirectResponse{
    return $parentId
    ?redirect()->route('folders.show',$parentId)
    :redirect()->route('folders.index');
}

}
