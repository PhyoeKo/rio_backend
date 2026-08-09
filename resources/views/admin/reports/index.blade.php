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
  .report-card-red {
    border-left: 5px solid #ff3366;
  }
  .stat-icon {
    font-size: 28px;
    opacity: 0.8;
  }
  .stat-val {
    font-size: 32px;
    font-weight: 700;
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
  .export-btn {
    background-color: #28a745;
    color: #ffffff !important;
    font-weight: 600;
    border: none;
    transition: background-color 0.2s;
  }
  .export-btn:hover {
    background-color: #218838;
  }
</style>
@endsection

@section ('container')
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between mb-4">
          <h4 class="card-title">Analytics Reports</h4>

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
          <div class="col-md-4 mb-3">
            <div class="card report-card report-card-yellow">
              <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                  <h6 class="text-muted text-uppercase font-weight-bold mb-1" style="font-size: 11px; letter-spacing: 0.5px;">Initial Ads Views</h6>
                  <div class="stat-val mt-1">{{ number_format($stats['ad_views']) }}</div>
                </div>
                <div class="stat-icon text-warning">
                  <i class="fa fa-bullhorn"></i>
                </div>
              </div>
            </div>
          </div>
          
          <div class="col-md-4 mb-3">
            <div class="card report-card report-card-blue">
              <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                  <h6 class="text-muted text-uppercase font-weight-bold mb-1" style="font-size: 11px; letter-spacing: 0.5px;">Banner Clicks</h6>
                  <div class="stat-val mt-1">{{ number_format($stats['banner_clicks']) }}</div>
                </div>
                <div class="stat-icon text-primary">
                  <i class="fa fa-picture-o"></i>
                </div>
              </div>
            </div>
          </div>

          <div class="col-md-4 mb-3">
            <div class="card report-card report-card-red">
              <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                  <h6 class="text-muted text-uppercase font-weight-bold mb-1" style="font-size: 11px; letter-spacing: 0.5px;">Live Channel Clicks</h6>
                  <div class="stat-val mt-1">{{ number_format($stats['channel_clicks']) }}</div>
                </div>
                <div class="stat-icon text-danger">
                  <i class="fa fa-play-circle"></i>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Filters Form -->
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
                <label class="font-weight-bold small text-muted">Event Type</label>
                <select name="log_type" class="form-control">
                  <option value="">All Events</option>
                  <option value="ad_view" @if(request('log_type') == 'ad_view') selected @endif>Initial Ads Views</option>
                  <option value="banner_click" @if(request('log_type') == 'banner_click') selected @endif>Banner Clicks</option>
                  <option value="channel_click" @if(request('log_type') == 'channel_click') selected @endif>Live Channel Clicks</option>
                </select>
              </div>
              <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-success flex-grow-1" style="background-color: #ffda03; border-color: #ffda03; color: #000000; font-weight: 600;">
                  <i class="fa fa-search mr-1"></i> Filter
                </button>
                <a href="{{ route('reports.export', request()->all()) }}" class="btn export-btn px-3" title="Export Excel / CSV">
                  <i class="fa fa-file-excel-o mr-1"></i> Export
                </a>
              </div>
            </div>
          </form>
        </div>

        <!-- Data List Table -->
        <div class="row">
          <div class="col-12">
            <div class="table-responsive">
              <table class="table table-bordered">
                <thead>
                  <tr class="bg-success text-white">
                    <th style="width: 80px;">#</th>
                    <th>Event Type</th>
                    <th>Item ID</th>
                    <th>Item Name</th>
                    <th>IP Address</th>
                    <th>Date & Time</th>
                  </tr>
                </thead>
                <tbody>
                  @forelse($data as $index => $item)
                  <tr>
                    <td>{{ $data->firstItem() + $index }}</td>
                    <td>
                      @if($item->log_type === 'ad_view')
                        <span class="badge badge-warning" style="background-color: #ffda03; color: #000000;">Initial Ad View</span>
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
                      No analytics logs found matching your filters.
                    </td>
                  </tr>
                  @endforelse
                </tbody>
              </table>
            </div>

            <!-- Pagination -->
            <nav class="d-flex justify-content-end mt-4">
              {{ $data->appends(request()->all())->links() }}
            </nav>
          </div>
        </div>

      </div>
    </div>
  </div>
</div>
@endsection
