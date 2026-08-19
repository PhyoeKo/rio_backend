@extends('admin.layouts.master')

@section('plugin-css')
<style>
  .report-card {
    border-radius: 12px;
    border: 1px solid #e4e8f0;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    background-color: #ffffff;
    transition: transform 0.2s ease, box-shadow 0.2s ease;
  }
  .report-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 16px rgba(0, 0, 0, 0.08);
  }
  .report-card-yellow {
    border-left: 5px solid #ffda03;
  }
  .report-card-blue {
    border-left: 5px solid #0056b3;
  }
  .report-card-green {
    border-left: 5px solid #28a745;
  }
  .report-card-red {
    border-left: 5px solid #ff3366;
  }
  .report-card-purple {
    border-left: 5px solid #6f42c1;
  }
  .stat-icon {
    font-size: 26px;
    opacity: 0.85;
  }
  .stat-val {
    font-size: 28px;
    font-weight: 800;
    line-height: 1.2;
    color: #1a202c;
  }
  .filter-form-box {
    background-color: #f8fafc;
    border-radius: 12px;
    border: 1px solid #e2e8f0;
    padding: 20px;
    margin-bottom: 24px;
  }
  .export-dropdown-btn {
    background-color: #28a745;
    color: #ffffff !important;
    font-weight: 600;
    border: none;
    border-radius: 8px;
    padding: 9px 16px;
    transition: background-color 0.2s;
  }
  .export-dropdown-btn:hover {
    background-color: #218838;
  }
  .nav-tabs .nav-link {
    font-weight: 600;
    color: #4a5568;
    border: none;
    border-bottom: 3px solid transparent;
    padding: 12px 20px;
  }
  .nav-tabs .nav-link.active {
    color: #000000;
    border-bottom-color: #ffda03;
    background-color: transparent;
  }
</style>
@endsection

@section ('container')
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-4">
          <h4 class="card-title font-weight-bold mb-0">Analytics & Ads Reports</h4>

          <nav aria-label="breadcrumb" class="mb-1">
            <ol class="breadcrumb">
              <li class="breadcrumb-item">
                <a href="{{ route('admin.index') }}">Dashboard</a>
              </li>
              <li class="breadcrumb-item active" aria-current="page">Reports</li>
            </ol>
          </nav>
        </div>

        <!-- Summary Cards -->
        <div class="row mb-4">
          <div class="col-md-20col col-md-3 col-sm-6 mb-3">
            <div class="card report-card report-card-green h-100">
              <div class="card-body d-flex align-items-center justify-content-between py-3">
                <div>
                  <h6 class="text-muted text-uppercase font-weight-bold mb-1" style="font-size: 11px; letter-spacing: 0.5px;">Unique Visitors</h6>
                  <div class="stat-val">{{ number_format($stats['unique_visitors']) }}</div>
                </div>
                <div class="stat-icon text-success">
                  <i class="fa fa-users"></i>
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-20col col-md-3 col-sm-6 mb-3">
            <div class="card report-card report-card-purple h-100">
              <div class="card-body d-flex align-items-center justify-content-between py-3">
                <div>
                  <h6 class="text-muted text-uppercase font-weight-bold mb-1" style="font-size: 11px; letter-spacing: 0.5px;">Ad Clicks</h6>
                  <div class="stat-val">{{ number_format($stats['ad_clicks']) }}</div>
                </div>
                <div class="stat-icon text-purple" style="color: #6f42c1;">
                  <i class="fa fa-mouse-pointer"></i>
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-20col col-md-2 col-sm-6 mb-3">
            <div class="card report-card report-card-yellow h-100">
              <div class="card-body d-flex align-items-center justify-content-between py-3">
                <div>
                  <h6 class="text-muted text-uppercase font-weight-bold mb-1" style="font-size: 11px; letter-spacing: 0.5px;">Ad Views</h6>
                  <div class="stat-val">{{ number_format($stats['ad_views']) }}</div>
                </div>
                <div class="stat-icon text-warning">
                  <i class="fa fa-eye"></i>
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-20col col-md-2 col-sm-6 mb-3">
            <div class="card report-card report-card-blue h-100">
              <div class="card-body d-flex align-items-center justify-content-between py-3">
                <div>
                  <h6 class="text-muted text-uppercase font-weight-bold mb-1" style="font-size: 11px; letter-spacing: 0.5px;">Banner Clicks</h6>
                  <div class="stat-val">{{ number_format($stats['banner_clicks']) }}</div>
                </div>
                <div class="stat-icon text-primary">
                  <i class="fa fa-picture-o"></i>
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-20col col-md-2 col-sm-6 mb-3">
            <div class="card report-card report-card-red h-100">
              <div class="card-body d-flex align-items-center justify-content-between py-3">
                <div>
                  <h6 class="text-muted text-uppercase font-weight-bold mb-1" style="font-size: 11px; letter-spacing: 0.5px;">Channel Clicks</h6>
                  <div class="stat-val">{{ number_format($stats['channel_clicks']) }}</div>
                </div>
                <div class="stat-icon text-danger">
                  <i class="fa fa-play-circle"></i>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Filters & Export Form -->
        <div class="filter-form-box">
          <form action="{{ route('reports.index') }}" method="GET" id="filter-form">
            <div class="row align-items-end">
              <div class="col-md-3 mb-2 mb-md-0">
                <label class="font-weight-bold small text-muted">Start Date</label>
                <input type="date" class="form-control" name="start_date" value="{{ request('start_date') }}">
              </div>
              <div class="col-md-3 mb-2 mb-md-0">
                <label class="font-weight-bold small text-muted">End Date</label>
                <input type="date" class="form-control" name="end_date" value="{{ request('end_date') }}">
              </div>
              <div class="col-md-3 mb-2 mb-md-0">
                <label class="font-weight-bold small text-muted">Type of Ad / Event</label>
                <select name="log_type" class="form-control">
                  <option value="">All Ad & Event Types</option>
                  <option value="ad_click" @if(request('log_type') == 'ad_click') selected @endif>Ad Clicks</option>
                  <option value="ad_view" @if(request('log_type') == 'ad_view') selected @endif>Ad Views</option>
                  <option value="banner_click" @if(request('log_type') == 'banner_click') selected @endif>Banner Clicks</option>
                  <option value="channel_click" @if(request('log_type') == 'channel_click') selected @endif>Live Channel Clicks</option>
                </select>
              </div>
              <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-warning flex-grow-1 mr-2" style="background-color: #ffda03; border-color: #ffda03; color: #000000; font-weight: 700;">
                  <i class="fa fa-search mr-1"></i> Filter
                </button>

                <!-- Export Dropdown -->
                <div class="dropdown">
                  <button class="btn export-dropdown-btn dropdown-toggle" type="button" id="exportMenuBtn" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fa fa-file-excel-o mr-1"></i> Export Excel
                  </button>
                  <div class="dropdown-menu dropdown-menu-right" aria-labelledby="exportMenuBtn">
                    <a class="dropdown-item py-2" href="{{ route('reports.export', array_merge(request()->all(), ['export_type' => 'ad_summary'])) }}">
                      <i class="fa fa-table text-success mr-2"></i> Export Ads Performance Summary
                    </a>
                    <a class="dropdown-item py-2" href="{{ route('reports.export', array_merge(request()->all(), ['export_type' => 'daily_visitors'])) }}">
                      <i class="fa fa-users text-primary mr-2"></i> Export Daily Unique Visitors
                    </a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item py-2" href="{{ route('reports.export', array_merge(request()->all(), ['export_type' => 'raw_logs'])) }}">
                      <i class="fa fa-list text-secondary mr-2"></i> Export Detailed Raw Logs
                    </a>
                  </div>
                </div>
              </div>
            </div>
          </form>
        </div>

        <!-- Navigation Tabs for Reports -->
        <ul class="nav nav-tabs mb-4" id="reportTabs" role="tablist">
          <li class="nav-item">
            <a class="nav-link active" id="ads-perf-tab" data-toggle="tab" href="#ads-perf" role="tab" aria-controls="ads-perf" aria-selected="true">
              <i class="fa fa-bar-chart mr-1"></i> Ads & Events Performance (by Date)
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" id="unique-visitors-tab" data-toggle="tab" href="#unique-visitors" role="tab" aria-controls="unique-visitors" aria-selected="false">
              <i class="fa fa-user-circle mr-1"></i> Unique Visitors by Days
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link" id="raw-logs-tab" data-toggle="tab" href="#raw-logs" role="tab" aria-controls="raw-logs" aria-selected="false">
              <i class="fa fa-list-alt mr-1"></i> Detailed Raw Logs
            </a>
          </li>
        </ul>

        <div class="tab-content" id="reportTabsContent">
          <!-- TAB 1: Ads Performance Breakdown -->
          <div class="tab-pane fade show active" id="ads-perf" role="tabpanel" aria-labelledby="ads-perf-tab">
            <div class="table-responsive">
              <table class="table table-bordered table-striped">
                <thead>
                  <tr class="bg-primary text-white">
                    <th style="width: 130px;">Date</th>
                    <th style="width: 150px;">Type of Ad / Event</th>
                    <th style="width: 100px;">Item ID</th>
                    <th>Ad / Item Name</th>
                    <th style="width: 160px;" class="text-center">Total Clicks / Views</th>
                    <th style="width: 160px;" class="text-center">Unique Visitors (IPs)</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($adPerformance as $perf)
                  <tr>
                    <td class="font-weight-bold"><code>{{ $perf->date }}</code></td>
                    <td>
                      @if($perf->log_type === 'ad_click')
                        <span class="badge badge-purple" style="background-color: #6f42c1; color: #fff;">Ad Click</span>
                      @elseif($perf->log_type === 'ad_view')
                        <span class="badge badge-warning" style="background-color: #ffda03; color: #000;">Ad View</span>
                      @elseif($perf->log_type === 'banner_click')
                        <span class="badge badge-primary">Banner Click</span>
                      @elseif($perf->log_type === 'channel_click')
                        <span class="badge badge-danger">Channel Click</span>
                      @else
                        <span class="badge badge-secondary">{{ $perf->log_type }}</span>
                      @endif
                    </td>
                    <td>{{ $perf->item_id ?? '-' }}</td>
                    <td class="font-weight-bold text-dark">{{ $perf->item_name ?? '-' }}</td>
                    <td class="text-center font-weight-bold text-primary" style="font-size: 16px;">
                      {{ number_format($perf->total_clicks) }}
                    </td>
                    <td class="text-center font-weight-bold text-success" style="font-size: 16px;">
                      {{ number_format($perf->unique_visitors) }}
                    </td>
                  </tr>
                  @empty
                  <tr>
                    <td colspan="6" class="text-center text-muted py-4">
                      No ad or event metrics found matching your selected date/type filter.
                    </td>
                  </tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>

          <!-- TAB 2: Unique Visitors by Days -->
          <div class="tab-pane fade" id="unique-visitors" role="tabpanel" aria-labelledby="unique-visitors-tab">
            <div class="table-responsive">
              <table class="table table-bordered table-hover">
                <thead>
                  <tr class="bg-success text-white">
                    <th style="width: 200px;">Visit Date</th>
                    <th>Unique Visitors Count (Distinct IPs)</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($dailyVisitors as $visitor)
                  <tr>
                    <td class="font-weight-bold"><code>{{ $visitor->visit_date }}</code></td>
                    <td>
                      <span class="badge badge-success px-3 py-2" style="font-size: 15px;">
                        <i class="fa fa-user mr-1"></i> {{ number_format($visitor->unique_visitors) }} Unique Visitors
                      </span>
                    </td>
                  </tr>
                  @empty
                  <tr>
                    <td colspan="2" class="text-center text-muted py-4">
                      No visitor records found.
                    </td>
                  </tr>
                  @endforelse
                </tbody>
              </table>
            </div>
          </div>

          <!-- TAB 3: Detailed Raw Logs -->
          <div class="tab-pane fade" id="raw-logs" role="tabpanel" aria-labelledby="raw-logs-tab">
            <div class="table-responsive">
              <table class="table table-bordered">
                <thead>
                  <tr class="bg-dark text-white">
                    <th style="width: 70px;">#</th>
                    <th style="width: 150px;">Event Type</th>
                    <th style="width: 100px;">Item ID</th>
                    <th>Item Name</th>
                    <th style="width: 160px;">IP Address</th>
                    <th style="width: 180px;">Date & Time</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($logs as $index => $item)
                  <tr>
                    <td>{{ $logs->firstItem() + $index }}</td>
                    <td>
                      @if($item->log_type === 'ad_click')
                        <span class="badge badge-purple" style="background-color: #6f42c1; color: #fff;">Ad Click</span>
                      @elseif($item->log_type === 'ad_view')
                        <span class="badge badge-warning" style="background-color: #ffda03; color: #000;">Ad View</span>
                      @elseif($item->log_type === 'banner_click')
                        <span class="badge badge-primary">Banner Click</span>
                      @elseif($item->log_type === 'channel_click')
                        <span class="badge badge-danger">Channel Click</span>
                      @else
                        <span class="badge badge-secondary">{{ $item->log_type }}</span>
                      @endif
                    </td>
                    <td>{{ $item->item_id ?? '-' }}</td>
                    <td class="font-weight-bold">{{ $item->item_name ?? '-' }}</td>
                    <td><code>{{ $item->ip_address ?? '-' }}</code></td>
                    <td>{{ $item->created_at->format('Y-m-d H:i:s') }}</td>
                  </tr>
                  @empty
                  <tr>
                    <td colspan="6" class="text-center text-muted py-4">
                      No log records found matching your filters.
                    </td>
                  </tr>
                  @endforelse
                </tbody>
              </table>
            </div>

            <!-- Pagination for Raw Logs -->
            <nav class="d-flex justify-content-end mt-4">
              {{ $logs->appends(request()->all())->links() }}
            </nav>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>
@endsection
