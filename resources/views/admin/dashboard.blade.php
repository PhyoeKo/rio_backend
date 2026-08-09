@extends('admin.layouts.master')

@section('container')
{{-- Row 1: System Totals --}}
<div class="row">
  <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 grid-margin stretch-card">
    <div class="card card-statistics" style="border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border: 1px solid rgba(0,0,0,0.08);">
      <div class="card-body">
        <div class="clearfix">
          <div class="float-left">
            <i class="mdi mdi-play-circle text-primary icon-lg" style="font-size: 2.5rem;"></i>
          </div>
          <div class="float-right">
            <p class="mb-0 text-right text-muted" style="font-weight: 600;">Live Channels</p>
            <div class="fluid-container">
              <h3 class="font-weight-medium text-right mb-0" style="font-size: 1.8rem; font-weight: 700; color: #333;">{{ $totalChannels }}</h3>
            </div>
          </div>
        </div>
        <p class="text-muted mt-3 mb-0" style="font-size: 12px;">
          <i class="mdi mdi-radio-tower mr-1 text-success" aria-hidden="true"></i> Video streaming feeds
        </p>
      </div>
    </div>
  </div>
  <div class="col-xl-6 col-lg-6 col-md-6 col-sm-6 grid-margin stretch-card">
    <div class="card card-statistics" style="border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border: 1px solid rgba(0,0,0,0.08);">
      <div class="card-body">
        <div class="clearfix">
          <div class="float-left">
            <i class="mdi mdi-newspaper text-warning icon-lg" style="font-size: 2.5rem;"></i>
          </div>
          <div class="float-right">
            <p class="mb-0 text-right text-muted" style="font-weight: 600;">News Articles</p>
            <div class="fluid-container">
              <h3 class="font-weight-medium text-right mb-0" style="font-size: 1.8rem; font-weight: 700; color: #333;">{{ $totalNews }}</h3>
            </div>
          </div>
        </div>
        <p class="text-muted mt-3 mb-0" style="font-size: 12px;">
          <i class="mdi mdi-clock mr-1 text-danger" aria-hidden="true"></i> Published sports blogs
        </p>
      </div>
    </div>
  </div>
</div>

{{-- Row 2: Interaction Clicks --}}
<div class="row">
  <div class="col-md-6 grid-margin stretch-card">
    <div class="card card-statistics" style="border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border: 1px solid rgba(0,0,0,0.08);">
      <div class="card-body">
        <div class="clearfix">
          <div class="float-left">
            <i class="mdi mdi-gesture-tap text-primary icon-lg" style="font-size: 2.5rem;"></i>
          </div>
          <div class="float-right">
            <p class="mb-0 text-right text-muted" style="font-weight: 600;">Banner Clicks</p>
            <div class="fluid-container">
              <h3 class="font-weight-medium text-right mb-0" style="font-size: 1.8rem; font-weight: 700; color: #0252a5;">{{ $totalBannerClicks }}</h3>
            </div>
          </div>
        </div>
        <p class="text-muted mt-3 mb-0" style="font-size: 12px;">
          <i class="mdi mdi-arrow-up-bold-circle text-primary" aria-hidden="true"></i> Total home slider engagements
        </p>
      </div>
    </div>
  </div>
  <div class="col-md-6 grid-margin stretch-card">
    <div class="card card-statistics" style="border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border: 1px solid rgba(0,0,0,0.08);">
      <div class="card-body">
        <div class="clearfix">
          <div class="float-left">
            <i class="mdi mdi-google-ads text-danger icon-lg" style="font-size: 2.5rem;"></i>
          </div>
          <div class="float-right">
            <p class="mb-0 text-right text-muted" style="font-weight: 600;">Ad Clicks</p>
            <div class="fluid-container">
              <h3 class="font-weight-medium text-right mb-0" style="font-size: 1.8rem; font-weight: 700; color: #a50202;">{{ $totalAdClicks }}</h3>
            </div>
          </div>
        </div>
        <p class="text-muted mt-3 mb-0" style="font-size: 12px;">
          <i class="mdi mdi-bullseye text-danger" aria-hidden="true"></i> Total splash screen ad redirects
        </p>
      </div>
    </div>
  </div>
</div>

{{-- Row 3: Unique Visitor Chart --}}
<div class="row">
  <div class="col-md-12 grid-margin">
    <div class="card" style="border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border: 1px solid rgba(0,0,0,0.08);">
      <div class="card-body">
        <h2 class="card-title mb-4" style="font-size: 1.25rem; font-weight: 700; color: #333;">Unique Visitor Analytics (Last 10 Days)</h2>
        <div style="height: 300px; width: 100%; position: relative;">
          <canvas id="visitsChart"></canvas>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- Row 4: Quick Actions Grid --}}
<div class="row">
  <div class="col-md-12 grid-margin">
    <div class="card" style="border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border: 1px solid rgba(0,0,0,0.08);">
      <div class="card-body">
        <h2 class="card-title mb-4" style="font-size: 1.25rem; font-weight: 700; color: #333;">Quick System Actions</h2>
        
        <div class="row">
          <div class="col-md-4 mb-4">
            <a href="{{ route('games.index') }}" style="text-decoration: none;">
              <div class="quick-action-card" style="padding: 24px; border-radius: 12px; background: #f8fafc; border: 1px solid rgba(0,0,0,0.05); transition: all 0.2s ease; text-align: center; height: 100%; display: flex; flex-direction: column; justify-content: center; align-items: center;">
                <i class="mdi mdi-soccer text-success" style="font-size: 32px; margin-bottom: 12px;"></i>
                <h4 style="font-size: 16px; font-weight: 700; color: #1e293b; margin-bottom: 8px;">Match Scheduling</h4>
                <p style="font-size: 13px; color: #64748b; margin: 0;">Configure game times, teams, scores and active channel links</p>
              </div>
            </a>
          </div>
          
          <div class="col-md-4 mb-4">
            <a href="{{ route('channels.index') }}" style="text-decoration: none;">
              <div class="quick-action-card" style="padding: 24px; border-radius: 12px; background: #f8fafc; border: 1px solid rgba(0,0,0,0.05); transition: all 0.2s ease; text-align: center; height: 100%; display: flex; flex-direction: column; justify-content: center; align-items: center;">
                <i class="mdi mdi-television-classic text-primary" style="font-size: 32px; margin-bottom: 12px;"></i>
                <h4 style="font-size: 16px; font-weight: 700; color: #1e293b; margin-bottom: 8px;">Live Stream Feeds</h4>
                <p style="font-size: 13px; color: #64748b; margin: 0;">Manage stand-alone TV channels and active stream parameters</p>
              </div>
            </a>
          </div>

          <div class="col-md-4 mb-4">
            <a href="{{ route('blogs.index') }}" style="text-decoration: none;">
              <div class="quick-action-card" style="padding: 24px; border-radius: 12px; background: #f8fafc; border: 1px solid rgba(0,0,0,0.05); transition: all 0.2s ease; text-align: center; height: 100%; display: flex; flex-direction: column; justify-content: center; align-items: center;">
                <i class="mdi mdi-file-document-box-outline text-warning" style="font-size: 32px; margin-bottom: 12px;"></i>
                <h4 style="font-size: 16px; font-weight: 700; color: #1e293b; margin-bottom: 8px;">News Editor</h4>
                <p style="font-size: 13px; color: #64748b; margin: 0;">Write articles, upload banner images and push alerts to devices</p>
              </div>
            </a>
          </div>

          <div class="col-md-4 mb-4">
            <a href="{{ route('ads.index') }}" style="text-decoration: none;">
              <div class="quick-action-card" style="padding: 24px; border-radius: 12px; background: #f8fafc; border: 1px solid rgba(0,0,0,0.05); transition: all 0.2s ease; text-align: center; height: 100%; display: flex; flex-direction: column; justify-content: center; align-items: center;">
                <i class="mdi mdi-video text-danger" style="font-size: 32px; margin-bottom: 12px;"></i>
                <h4 style="font-size: 16px; font-weight: 700; color: #1e293b; margin-bottom: 8px;">Splash Screen Ads</h4>
                <p style="font-size: 13px; color: #64748b; margin: 0;">Upload campaign banners, media links, timers and durations</p>
              </div>
            </a>
          </div>

          <div class="col-md-4 mb-4">
            <a href="{{ route('leagues.index') }}" style="text-decoration: none;">
              <div class="quick-action-card" style="padding: 24px; border-radius: 12px; background: #f8fafc; border: 1px solid rgba(0,0,0,0.05); transition: all 0.2s ease; text-align: center; height: 100%; display: flex; flex-direction: column; justify-content: center; align-items: center;">
                <i class="mdi mdi-star text-info" style="font-size: 32px; margin-bottom: 12px;"></i>
                <h4 style="font-size: 16px; font-weight: 700; color: #1e293b; margin-bottom: 8px;">Football Leagues</h4>
                <p style="font-size: 13px; color: #64748b; margin: 0;">Register tournaments, update category logos and team associations</p>
              </div>
            </a>
          </div>

          <div class="col-md-4 mb-4">
            <a href="{{ route('setting.index') }}" style="text-decoration: none;">
              <div class="quick-action-card" style="padding: 24px; border-radius: 12px; background: #f8fafc; border: 1px solid rgba(0,0,0,0.05); transition: all 0.2s ease; text-align: center; height: 100%; display: flex; flex-direction: column; justify-content: center; align-items: center;">
                <i class="mdi mdi-settings-box text-secondary" style="font-size: 32px; margin-bottom: 12px;"></i>
                <h4 style="font-size: 16px; font-weight: 700; color: #1e293b; margin-bottom: 8px;">App Configurations</h4>
                <p style="font-size: 13px; color: #64748b; margin: 0;">Modify global configurations, server metadata, and general keys</p>
              </div>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection

@section('custom-js')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  $(function() {
    var ctx = document.getElementById('visitsChart').getContext('2d');
    var chart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($dates) !!},
            datasets: [{
                label: 'Unique Visits',
                data: {!! json_encode($visitCounts) !!},
                backgroundColor: 'rgba(255, 218, 3, 0.08)',
                borderColor: '#ffda03',
                borderWidth: 3,
                pointBackgroundColor: '#ffda03',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 5,
                pointHoverRadius: 7,
                fill: true,
                tension: 0.4
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1,
                        precision: 0,
                        color: '#64748b',
                        font: {
                            family: 'Inter',
                            size: 12
                        }
                    },
                    grid: {
                        color: 'rgba(0, 0, 0, 0.04)'
                    }
                },
                x: {
                    ticks: {
                        color: '#64748b',
                        font: {
                            family: 'Inter',
                            size: 12
                        }
                    },
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
  });
</script>
@endsection