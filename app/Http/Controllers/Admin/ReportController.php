<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ClickLog;
use App\Models\VisitLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class ReportController extends Controller
{
    /**
     * Display a listing of click/view logs & analytics.
     */
    public function index(Request $request)
    {
        // Default to today if no dates are provided
        $startDate = $request->input('start_date', now()->format('Y-m-d'));
        $endDate = $request->input('end_date', now()->format('Y-m-d'));
        $logType = $request->input('log_type');

        // Cache key based on filters
        $cacheKey = "reports_data_{$startDate}_{$endDate}_{$logType}";

        $cachedData = Cache::remember($cacheKey, 300, function () use ($startDate, $endDate, $logType) {
            // 1. Calculate overall summary statistics
            $clickStatQuery = ClickLog::query();

            if ($startDate) {
                $clickStatQuery->whereDate('created_at', '>=', $startDate);
            }
            if ($endDate) {
                $clickStatQuery->whereDate('created_at', '<=', $endDate);
            }

            // Using single query with aggregation for click stats to save DB roundtrips
            $clickStats = (clone $clickStatQuery)
                ->selectRaw('
                    COUNT(DISTINCT ip_address) as unique_visitors,
                    SUM(CASE WHEN log_type = "ad_click" THEN 1 ELSE 0 END) as ad_clicks,
                    SUM(CASE WHEN log_type = "ad_view" THEN 1 ELSE 0 END) as ad_views,
                    SUM(CASE WHEN log_type = "banner_click" THEN 1 ELSE 0 END) as banner_clicks,
                    SUM(CASE WHEN log_type = "channel_click" THEN 1 ELSE 0 END) as channel_clicks
                ')->first();

            $stats = [
                'unique_visitors' => $clickStats->unique_visitors ?? 0,
                'ad_clicks' => $clickStats->ad_clicks ?? 0,
                'ad_views' => $clickStats->ad_views ?? 0,
                'banner_clicks' => $clickStats->banner_clicks ?? 0,
                'channel_clicks' => $clickStats->channel_clicks ?? 0,
            ];

            // 2. Daily Unique Visitors
            $dailyVisitors = (clone $clickStatQuery)
                ->select(DB::raw('DATE(created_at) as visit_date'), DB::raw('count(DISTINCT ip_address) as unique_visitors'))
                ->groupBy(DB::raw('DATE(created_at)'))
                ->orderBy('visit_date', 'desc')
                ->get();

            // 3. Ad & Event Performance Breakdown (Grouped by Date, log_type, item_name)
            $adPerfQuery = ClickLog::query();
            if ($startDate) {
                $adPerfQuery->whereDate('created_at', '>=', $startDate);
            }
            if ($endDate) {
                $adPerfQuery->whereDate('created_at', '<=', $endDate);
            }
            if ($logType) {
                $adPerfQuery->where('log_type', $logType);
            }

            $adPerformance = $adPerfQuery
                ->select(
                    DB::raw('DATE(created_at) as date'),
                    'log_type',
                    'item_id',
                    'item_name',
                    DB::raw('count(*) as total_clicks'),
                    DB::raw('count(DISTINCT ip_address) as unique_visitors')
                )
                ->groupBy(DB::raw('DATE(created_at)'), 'log_type', 'item_id', 'item_name')
                ->orderBy(DB::raw('DATE(created_at)'), 'desc')
                ->orderBy('total_clicks', 'desc')
                ->get();

            return [
                'stats' => $stats,
                'dailyVisitors' => $dailyVisitors,
                'adPerformance' => $adPerformance,
            ];
        });

        // 4. Raw Logs List (Paginated) - Cannot be cached effectively due to pagination
        $logsQuery = ClickLog::query();
        if ($startDate) {
            $logsQuery->whereDate('created_at', '>=', $startDate);
        }
        if ($endDate) {
            $logsQuery->whereDate('created_at', '<=', $endDate);
        }
        if ($logType) {
            $logsQuery->where('log_type', $logType);
        }

        $logs = $logsQuery->orderBy('created_at', 'desc')->paginate(20);

        return view('admin.reports.index', [
            'stats' => $cachedData['stats'],
            'dailyVisitors' => $cachedData['dailyVisitors'],
            'adPerformance' => $cachedData['adPerformance'],
            'logs' => $logs
        ]);
    }

    /**
     * Export reports data to CSV/Excel format.
     */
    public function exportExcel(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $logType = $request->input('log_type');
        $exportType = $request->input('export_type', 'ad_summary'); // 'ad_summary', 'daily_visitors', or 'raw_logs'

        $fileName = 'report_' . $exportType . '_' . date('Y-m-d_H-i-s') . '.csv';

        $headers = [
            "Content-type" => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        if ($exportType === 'daily_visitors') {
            $query = ClickLog::query();
            if ($startDate) {
                $query->whereDate('created_at', '>=', $startDate);
            }
            if ($endDate) {
                $query->whereDate('created_at', '<=', $endDate);
            }

            $data = $query->select(DB::raw('DATE(created_at) as visit_date'), DB::raw('count(DISTINCT ip_address) as unique_visitors'))
                ->groupBy(DB::raw('DATE(created_at)'))
                ->orderBy('visit_date', 'desc')
                ->get();

            $columns = ['Date', 'Unique Visitors Count'];

            $callback = function() use ($data, $columns) {
                $file = fopen('php://output', 'w');
                fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF)); // UTF-8 BOM
                fputcsv($file, $columns);

                foreach ($data as $row) {
                    fputcsv($file, [
                        $row->visit_date,
                        $row->unique_visitors
                    ]);
                }
                fclose($file);
            };

        } elseif ($exportType === 'raw_logs') {
            $query = ClickLog::query();
            if ($startDate) {
                $query->whereDate('created_at', '>=', $startDate);
            }
            if ($endDate) {
                $query->whereDate('created_at', '<=', $endDate);
            }
            if ($logType) {
                $query->where('log_type', $logType);
            }

            $data = $query->orderBy('created_at', 'desc')->get();
            $columns = ['ID', 'Event Type', 'Item ID', 'Item Name', 'IP Address', 'Date & Time'];

            $callback = function() use ($data, $columns) {
                $file = fopen('php://output', 'w');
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

        } else {
            // Default: 'ad_summary' (Ad & Event Performance Summary by Date)
            $query = ClickLog::query();
            if ($startDate) {
                $query->whereDate('created_at', '>=', $startDate);
            }
            if ($endDate) {
                $query->whereDate('created_at', '<=', $endDate);
            }
            if ($logType) {
                $query->where('log_type', $logType);
            }

            $data = $query->select(
                    DB::raw('DATE(created_at) as date'),
                    'log_type',
                    'item_id',
                    'item_name',
                    DB::raw('count(*) as total_clicks'),
                    DB::raw('count(DISTINCT ip_address) as unique_visitors')
                )
                ->groupBy(DB::raw('DATE(created_at)'), 'log_type', 'item_id', 'item_name')
                ->orderBy(DB::raw('DATE(created_at)'), 'desc')
                ->orderBy('total_clicks', 'desc')
                ->get();

            $columns = ['Date', 'Type of Ad / Event', 'Item ID', 'Ad / Item Name', 'Total Clicks / Views', 'Unique Visitors (Unique IPs)'];

            $callback = function() use ($data, $columns) {
                $file = fopen('php://output', 'w');
                fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
                fputcsv($file, $columns);

                foreach ($data as $row) {
                    $typeLabel = match($row->log_type) {
                        'ad_click' => 'Ad Click',
                        'ad_view' => 'Ad View',
                        'banner_click' => 'Banner Click',
                        'channel_click' => 'Channel Click',
                        default => strtoupper(str_replace('_', ' ', $row->log_type))
                    };

                    fputcsv($file, [
                        $row->date,
                        $typeLabel,
                        $row->item_id ?? '-',
                        $row->item_name ?? '-',
                        $row->total_clicks,
                        $row->unique_visitors
                    ]);
                }
                fclose($file);
            };
        }

        return response()->stream($callback, 200, $headers);
    }
}
