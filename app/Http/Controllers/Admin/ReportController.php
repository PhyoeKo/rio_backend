<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ClickLog;

class ReportController extends Controller
{
    /**
     * Display a listing of click/view logs.
     */
    public function index(Request $request)
    {
        $query = ClickLog::query();

        // 1. Calculate overall summary statistics (unfiltered or filtered? Usually overall is good, but let's calculate based on date filter if selected, to match filter criteria)
        $statQuery = ClickLog::query();
        if ($request->has('start_date') && $request->start_date) {
            $statQuery->whereDate('created_at', '>=', $request->start_date);
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->has('end_date') && $request->end_date) {
            $statQuery->whereDate('created_at', '<=', $request->end_date);
            $query->whereDate('created_at', '<=', $request->end_date);
        }

        $stats = [
            'ad_views' => (clone $statQuery)->where('log_type', 'ad_view')->count(),
            'banner_clicks' => (clone $statQuery)->where('log_type', 'banner_click')->count(),
            'channel_clicks' => (clone $statQuery)->where('log_type', 'channel_click')->count(),
        ];

        // 2. Filter list by type
        if ($request->has('log_type') && $request->log_type) {
            $query->where('log_type', $request->log_type);
        }

        // 3. Paginate logs
        $data = $query->orderBy('created_at', 'desc')->paginate(20);

        return view('admin.reports.index', compact('data', 'stats'));
    }

    /**
     * Export reports data to CSV/Excel format.
     */
    public function exportExcel(Request $request)
    {
        $query = ClickLog::query();
        
        if ($request->has('start_date') && $request->start_date) {
            $query->whereDate('created_at', '>=', $request->start_date);
        }
        if ($request->has('end_date') && $request->end_date) {
            $query->whereDate('created_at', '<=', $request->end_date);
        }
        if ($request->has('log_type') && $request->log_type) {
            $query->where('log_type', $request->log_type);
        }
        
        $data = $query->orderBy('created_at', 'desc')->get();
        
        $fileName = 'reports_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            "Content-type" => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];
        
        $columns = ['ID', 'Log Type', 'Item ID', 'Item Name', 'IP Address', 'Date & Time'];
        
        $callback = function() use($data, $columns) {
            $file = fopen('php://output', 'w');
            
            // Add UTF-8 BOM for proper Excel encoding of non-ASCII text
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
            
            fputcsv($file, $columns);
            
            foreach ($data as $row) {
                fputcsv($file, [
                    $row->id,
                    strtoupper(str_replace('_', ' ', $row->log_type)),
                    $row->item_id ?? '-',
                    $row->item_name ?? '-',
                    $row->ip_address ?? '-',
                    $row->created_at->format('Y-m-d H:i:s')
                ]);
            }
            
            fclose($file);
        };
        
        return response()->stream($callback, 200, $headers);
    }
}
