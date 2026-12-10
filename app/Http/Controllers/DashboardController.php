<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View{
        $user=$request->user();

        $totalFiles=$user->files()->count();
        $totalFolders=$user->folders()->count();
        $totalSize=(int) $user->files()->sum('size');


        //Son yuklenmis 5 fayl

        $recentFiles=$user->files()
        ->with('folder')
        ->latest()
        ->limit(5)
        ->get();

        //Format statistikasi: jpg ve jpeg birlikde sayilir

        $typesStats=$user->files()
        ->selectRaw("CASE WHEN extension='jpeg' THEN 'jpg' ELSE extension END AS ext, COUNT(*) AS total, SUM(size) AS size")
        ->groupBy('ext')
        ->orderByDesc('total')
        ->limit(5)
        ->get();


        return view('dashboard', [
            'totalFiles'=> $totalFiles,
            'totalFolders'=>$totalFolders,
            'totalSize'=>$totalSize,
            'recentFiles'=>$recentFiles,
            'typeStats'=> $typesStats,
        ]);
    }
}
