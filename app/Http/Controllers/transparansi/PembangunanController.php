<?php

namespace App\Http\Controllers\transparansi;

use App\Http\Controllers\Controller;
use App\Services\ProjectPublicService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PembangunanController extends Controller
{
    /** Project statuses in the database with the label shown to visitors. */
    private const STATUSES = ['Selesai' => 'Selesai', 'Sedang Berjalan' => 'Sedang Berjalan', 'Akan Dilaksanakan' => 'Belum Dimulai'];

    public function __invoke(Request $request, ProjectPublicService $service): View
    {
        $projects = $service->projects();
        $requested = $request->query('status');
        $status = is_string($requested) && isset(self::STATUSES[$requested]) ? $requested : null;

        return view('pages.pembangunan', [
            'projects' => $status === null ? $projects : $projects->where('status', $status),
            'status' => $status,
            'labels' => self::STATUSES,
            'total' => $projects->count(),
            'counts' => $projects->countBy('status'),
        ]);
    }
}
