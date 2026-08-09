@extends('admin.layouts.master')

@section('plugin-css')
<style>
  .fab-container {
    position: fixed;
    bottom: 40px;
    right: 40px;
    z-index: 9999;
    display: flex;
    flex-direction: column-reverse;
    align-items: center;
    gap: 12px;
  }
  .fab-main {
    width: 56px;
    height: 56px;
    background-color: #ffda03;
    color: #000000;
    border-radius: 50%;
    border: none;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
    font-size: 20px;
    cursor: pointer;
    transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
  }
  .fab-container:hover .fab-main {
    transform: rotate(45deg);
    background-color: #ffe135;
  }
  .fab-options {
    display: flex;
    flex-direction: column-reverse;
    align-items: center;
    gap: 12px;
    opacity: 0;
    visibility: hidden;
    transform: translateY(20px);
    transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
  }
  .fab-container:hover .fab-options {
    opacity: 1;
    visibility: visible;
    transform: translateY(0);
  }
  .fab-sub {
    position: relative;
    width: 44px;
    height: 44px;
    background-color: #ffffff;
    color: #000000 !important;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 3px 8px rgba(0, 0, 0, 0.2);
    font-size: 16px;
    transition: all 0.2s ease;
    text-decoration: none !important;
  }
  .fab-sub:hover {
    transform: scale(1.1);
    background-color: #f5f6fa;
  }
  .fab-tooltip {
    position: absolute;
    right: 56px;
    background-color: rgba(0, 0, 0, 0.8);
    color: #ffffff;
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 11px;
    white-space: nowrap;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.2s ease;
  }
  .fab-sub:hover .fab-tooltip {
    opacity: 1;
  }
</style>
@endsection

@section ('container')
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between">
          <h4 class="card-title">Advertisement</h4>

          <nav aria-label="breadcrumb" class="mb-1">
            <ol class="breadcrumb">
              <li class="breadcrumb-item">
                <a href="{{ route('admin.index') }}">Dashboard</a>
              </li>
              <li class="breadcrumb-item active" aria-current="page">Advertisement</li>
            </ol>
          </nav>
        </div>

        <form action="{{ route('ads.index') }}" method="GET">
          <div class="row">
            <div class="col col-md-2">
              <div class="form-group">
                <select name="type" class="form-control">
                  <option value="">Select Type</option>
                  <option value="video">Video</option>
                  <option value="image">Image</option>
                </select>
              </div>
            </div>
            <div class="col col-md-3">
              <input class="btn btn-success" type="submit" value="Search"> 
            </div>
          </div>
        </form>
        <!-- /.d-flex -->

        <div class="row">
          <div class="col-12">
            <div class="table-responsive">
              <table id="order-listing" class="table">
                <thead>
                  <tr class="bg-success text-white">
                    <th>#</th>
                    <th>Video</th>
                    <th>Video Duration</th>
                    <th>Image</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($data as $index => $item)
                  <tr>
                    <td>{{ $index + 1}}</td>
                    <td>
                      @if ($item->video_url)
                        <video src="{{ asset(Storage::url($item->video_url)) }}" width="200" height="auto" controls></video>
                      @endif
                    </td>
                    <td>
                      @if ($item->video_url)
                        {{ $item->video_duration }} sec</td>
                      @endif
                    <td>
                      @if ($item->image)
                        <div class="preview-thumbnail">
                          <img src="{{ asset(Storage::url($item->image)) }}" alt="image" class="image">
                        </div>
                      @endif
                    </td>
                    <td>{{ $item->type }}</td>
                    <td>
                      <label class="custom-switch">
                        <input type="checkbox" class="toggle-status" data-id="{{ $item->id }}" {{ $item->status ? 'checked' : '' }}>
                        <span class="slider"></span>
                      </label>
                    </td>
                    <td>
                      <a href="{{ route('ads.edit', $item) }}" class="btn btn-icons btn-light">
                        <span class="fa fa-edit fa-lg text-primary"></span>
                      </a>
                      <button class="btn btn-light" data-toggle="modal" data-target="#delete-ads-{{$item->id}}"><span class="fa fa-trash fa-lg text-danger"></span>
                      </button>
  
                      <!-- Delete Modal -->
                      <div class="modal fade" id="delete-ads-{{$item->id}}" tabindex="-1" role="dialog" aria-labelledby="Add New" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h5 class="modal-title">Confirmation!</h5>
                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                              </button>
                            </div>
                            <form action="{{ route('ads.destroy', $item) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                                
                              <div class="modal-body text-center">
                                   <span>Are you sure want to delete?</span>
                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-dismiss="modal">No</button>
                                <button type="submit" class="btn btn-success">Yes</button>
                              </div>
                            </form>
                          </div>
                        </div>
                      </div>
                    </td>
                  </tr>
                  @endforeach
                </tbody>
              </table>
            </div>
            <!-- /.table-responsive -->
          </div>
          <!-- /.col -->

          <!-- pagination -->
          <nav class="col-12 d-flex justify-content-end mt-4">
            {{ $data->appends($_GET)->links() }}
          </nav>
          <!-- /.col -->
        </div>
        <!-- /.row -->
      </div>
      <!-- /.card-body -->
    </div>
    <!-- /.card -->
  </div>
  <!-- /.col -->
</div>

<div class="fab-container">
  <div class="fab-options">
    <a href="{{ route('ads.create') }}" class="fab-sub" title="Add Image Ad">
      <i class="fa fa-picture-o"></i> <span class="fab-tooltip">Image Ad</span>
    </a>
    <a href="{{ route('ads.createVideo') }}" class="fab-sub" title="Add Video Ad">
      <i class="fa fa-video-camera"></i> <span class="fab-tooltip">Video Ad</span>
    </a>
  </div>
  <button class="fab-main" title="Add Ad">
    <i class="fa fa-plus"></i>
  </button>
</div>
@endsection

@section('plugin-js')

@endsection

@section('custom-js')

<script>
  $(function () {
    $('.toggle-status').on('change', function() {
        var adId = $(this).data('id');
        var isChecked = $(this).is(':checked');
        var self = this;
        
        $.ajax({
            url: '{{ url("admin/ads/toggle") }}/' + adId,
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    console.log('Ad status toggled successfully:', response.status);
                }
            },
            error: function(xhr) {
                alert('Error toggling ad status. Please try again.');
                $(self).prop('checked', !isChecked);
            }
        });
    });
  });
</script>
@endsection