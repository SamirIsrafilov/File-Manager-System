<?php

namespace App\Http\Controllers;

use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;

abstract class Controller
{
    use AuthorizesRequests;

    protected function redirectToFolder(?int $folderId): RedirectResponse{
        return $folderId
        ? redirect()->route('folders.show', $folderId)
        : redirect()->route('folders.index');
    }
}
