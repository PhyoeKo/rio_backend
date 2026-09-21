@extends('admin.layouts.master')

@section('plugin-css')
<style>
  .btn-float-add {
    position: fixed;
    bottom: 40px;
    right: 40px;
    width: 56px;
    height: 56px;
    background-color: #ffda03;
    color: #000000 !important;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.25);
    z-index: 9999;
    font-size: 20px;
    transition: all 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    text-decoration: none !important;
  }
  .btn-float-add:hover {
    transform: scale(1.1) translateY(-3px);
    box-shadow: 0 8px 16px rgba(255, 218, 3, 0.3);
    background-color: #ffe135;
  }
  .btn-float-add:active {
    transform: scale(0.95) translateY(0);
  }
</style>
@endsection

@section ('container')
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between">
          <h4 class="card-title">Channel</h4>

          <nav aria-label="breadcrumb" class="mb-1">
            <ol class="breadcrumb">
              <li class="breadcrumb-item">
                <a href="{{ route('admin.index') }}">Dashboard</a>
              </li>
              <li class="breadcrumb-item active" aria-current="page">Channel</li>
            </ol>
          </nav>
        </div>

        <form action="{{ route('channels.index') }}" method="GET">
          <div class="row">
            <div class="col col-md-2">
              <div class="form-group">
                <input type="text" class="form-control" name="keyword" value="{{ request('keyword') }}" placeholder="Keyword">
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
                    <th>Image</th>
                    <th>Name</th>
                    <th>Viewers</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($data as $index => $item)
                  <tr>
                    <td>{{ $index + 1}}</td>
                    <td>
                      <div class="preview-thumbnail">
                        <img src="{{ asset(Storage::url($item->image)) }}" alt="image" class="table-thumbnail-image" style="width: 80px; height: 45px; border-radius: 6px; object-fit: cover; border: 1px solid #e2e8f0; box-shadow: rgba(0,0,0,0.1) 0 2px 4px;"> 
                      </div>
                    </td>
                    <td>{{ $item->name }}</td>
                    <td>
                      <span class="badge badge-info" style="font-size: 12px;">
                        <i class="fa fa-users"></i> {{ $item->active_viewers }}
                        @if($item->max_viewers > 0)
                          / {{ $item->max_viewers }}
                        @else
                          (No Limit)
                        @endif
                      </span>
                    </td>
                    <td>
                      <a href="{{ route('channels.show', $item) }}" class="btn btn-icons btn-light">
                        <span class="fa fa-eye fa-lg text-primary"></span>
                      </a>
                      <button class="btn btn-light" data-toggle="modal" data-target="#delete-channel-{{$item->id}}">
                        <span class="fa fa-trash fa-lg text-danger"></span>
                      </button>
                      <label class="custom-switch" style="vertical-align: middle; margin-left: 8px; margin-bottom: 0;">
                        <input type="checkbox" class="toggle-status" data-id="{{ $item->id }}" {{ $item->status ? 'checked' : '' }}>
                        <span class="slider"></span>
                      </label>
                      <!-- Delete Modal -->
                      <div class="modal fade" id="delete-channel-{{$item->id}}" tabindex="-1" role="dialog" aria-labelledby="Add New" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h5 class="modal-title">Confirmation!</h5>
                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                              </button>
                            </div>
                            <form action="{{ route('channels.destroy', $item) }}" method="POST" class="d-inline">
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

<a href="{{ route('channels.create') }}" class="btn-float-add" title="Add New Channel">
  <i class="fa fa-plus"></i>
</a>
@endsection

@section('plugin-js')

@endsection

@section('custom-js')
<script>
  $(function () {
    $('.toggle-status').on('change', function() {
        var channelId = $(this).data('id');
        var isChecked = $(this).is(':checked');
        var self = this;
        
        $.ajax({
            url: '{{ url("admin/channels/toggle") }}/' + channelId,
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    console.log('Channel status toggled successfully:', response.status);
                }
            },
            error: function(xhr) {
                alert('Error toggling channel status. Please try again.');
                $(self).prop('checked', !isChecked);
            }
        });
    });
  });
</script>
@endsection