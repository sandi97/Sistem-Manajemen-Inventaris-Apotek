<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use App\Services\ReportAccessService;
use App\Services\StockReportService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BerandaController extends Controller
{
    public function berandaBackend(
        Request $request,
        ReportAccessService $access,
        StockReportService $stockReports
    ): View {
        $user = $request->user();
        abort_unless($user instanceof Pengguna, 403);
        $inventory = $access->allows($user, 'persediaan')
            ? $stockReports->dashboard()
            : null;

        return view('backend.v_beranda.index', [
            'judul' => 'Halaman Beranda',
            'inventory' => $inventory,
        ]);
    }
}
