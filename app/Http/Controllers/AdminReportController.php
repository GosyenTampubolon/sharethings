<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;

class AdminReportController extends Controller
{
    // Menampilkan seluruh laporan
    public function index()
    {
        $reports = Report::with([
            'reporter',
            'reportedUser',
            'item'
        ])
            ->latest()
            ->get();

        return view('admin.reports.index', compact('reports'));
    }

    // Memproses laporan
    public function update(Request $request, Report $report)
    {
        // Validasi status laporan
        $validated = $request->validate([
            'status' => 'required|in:resolved,rejected',
        ]);

        // Laporan yang sudah diproses tidak bisa diproses ulang
        if ($report->status !== 'pending') {
            return back()->withErrors([
                'report' => 'Laporan ini sudah pernah diproses.',
            ]);
        }

        // Perbarui status laporan
        $report->update([
            'status' => $validated['status'],
        ]);

        return back()->with(
            'success',
            'Status laporan berhasil diperbarui.'
        );
    }
}
