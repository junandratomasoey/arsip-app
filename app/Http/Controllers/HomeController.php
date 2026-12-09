<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Models\Work;
use App\Models\WorkType;
use Illuminate\View\View;

/**
 * Beranda publik. Semua angka & daftar hanya dari pekerjaan berstatus
 * Publik (dan dokumen Publik di dalamnya), sama dengan aturan /pustaka,
 * supaya beranda tidak membocorkan apa pun milik pekerjaan internal.
 */
class HomeController extends Controller
{
    public function __invoke(): View
    {
        $publicWorkIds = Work::public()->select('id');

        $stats = [
            'works' => Work::public()->count(),
            'documents' => Document::public()->whereIn('work_id', $publicWorkIds)->count(),
            'regencies' => Work::public()->whereNotNull('regency')->where('regency', '!=', '')->distinct()->count('regency'),
        ];

        $latestWorks = Work::public()
            ->with('workType')
            ->withCount('publicDocuments')
            ->latest()
            ->limit(5)
            ->get();

        $workTypes = WorkType::query()
            ->withCount(['works' => fn ($q) => $q->public()])
            ->get()
            ->filter(fn ($type) => $type->works_count > 0)
            ->sortByDesc('works_count')
            ->take(8)
            ->values();

        return view('welcome', compact('stats', 'latestWorks', 'workTypes'));
    }
}
