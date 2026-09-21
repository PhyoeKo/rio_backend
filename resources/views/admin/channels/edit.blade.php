@extends('admin.layouts.master')

@section('plugin-css')
 <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.16/dist/summernote-bs4.min.css" rel="stylesheet">
@stop

@section('container')
<div class="row grid-margin">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between">
          <h4 class="card-title">Edit Channel</h4>

          <nav aria-label="breadcrumb" class="mb-1">
            <ol class="breadcrumb">
              <li class="breadcrumb-item">
                <a href="{{ route('admin.index') }}">Dashboard</a>
              </li>
              <li class="breadcrumb-item">
                <a href="{{ route('channels.index') }}">Channel</a>
              </li>
              <li class="breadcrumb-item active" aria-current="page">Edit</li>
            </ol>
          </nav>
        </div>

        <div class="row">
          <div class="col-md-12">
            <form method="POST" action="{{ route('channels.update',$channel) }}" enctype="multipart/form-data">
              @csrf
              @method('PATCH')

              <fieldset>

                <div class="row justify-content-md-center">
                  <div class="col col-md-6 col-lg-5">
                    <!-- image -->
                    <div class="form-group text-center">
                      <div class="channel-card-yt-preview-container">
                        <!-- Preview Card -->
                        <div class="channel-card-yt" style="width: 100%; max-width: 320px; margin: 0 auto; text-align: left; pointer-events: none; background: #0b0c10; padding: 12px; border-radius: 12px; border: 1px solid #212631; box-shadow: rgba(0, 0, 0, 0.5) 0 8px 24px -4px;">
                          <div class="channel-thumbnail-wrapper-yt" style="position: relative; width: 100%; aspect-ratio: 16 / 9; border-radius: 12px; overflow: hidden; background-color: #000; display: flex; align-items: center; justify-content: center; border: 1px solid #212631;">
                            <img src="{{ Storage::url($channel->image) }}" class="avatar-preview-image" style="width: 100%; height: 100%; object-fit: cover;" alt="avatar">
                            <div class="channel-live-badge-yt" style="position: absolute; top: 12px; left: 12px; background-color: #ff3366; color: #fff; font-size: 11px; font-weight: 700; padding: 3px 8px; border-radius: 4px; letter-spacing: 0.5px;">LIVE</div>
                          </div>
                          
                          <div class="channel-details-yt" style="display: flex; gap: 12px; padding: 12px 4px 8px 4px;">
                            <img src="{{ Storage::url($channel->image) }}" class="avatar-preview-avatar" style="width: 36px; height: 36px; border-radius: 50%; object-fit: cover; border: 1px solid #212631;" />
                            <div class="channel-meta-yt" style="display: flex; flex-direction: column; flex-grow: 1; min-width: 0;">
                              <div class="channel-title-yt-preview" style="font-size: 14px; font-weight: 600; color: #f5f6fa; line-height: 1.35; margin-bottom: 4px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; font-family: 'Inter', sans-serif;">{{ $channel->name }} - Live Sports Stream</div>
                              <div class="channel-owner-yt" style="display: flex; align-items: center; gap: 4px; font-size: 12px; color: #8f96a3; margin-bottom: 2px; font-family: 'Inter', sans-serif;">
                                <span class="channel-owner-yt-preview">{{ $channel->name }}</span>
                                <span class="channel-verify-badge-yt" style="display: inline-flex; align-items: center; justify-content: center; background-color: #8f96a3; color: #0b0c10; width: 12px; height: 12px; border-radius: 50%; font-size: 8px; font-weight: 900;">✓</span>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      <h6 class="mt-3">Select Cover Image...</h6>
                      <p class="text-muted small">Recommended aspect ratio: <strong>16:9</strong> (e.g. <code>1280 x 720 px</code>). Max size: <strong>10 MB</strong>.</p>
                      <input type="file" name="image" class="image-upload-preview" accept=".png, .jpg, .jpeg" style="margin: 10px auto;" />
                        @if($errors->has('image'))
                          <label class="error mt-2 text-danger">{{ $errors->first('image') }}</label>
                        @endif
                    </div>
                  </div>
                </div>

                <!-- name -->
                @component('components.textbox')
                  @slot('title', 'Name *')  
                  @slot('name', 'name')
                  @slot('placeholder', 'Enter content name')
                  @slot('value', $channel->name)
                  @slot('autofocus', 'autofocus')
                  @slot('required', 'required')
                @endcomponent

                @component('components.textbox')
                  @slot('title', 'Link URL')  
                  @slot('name', 'url')
                  @slot('placeholder', 'Enter Link URL')
                  @slot('value', $channel->url)
                  @slot('autofocus', 'autofocus')
                  @slot('required', 'required')
                @endcomponent

                <div class="form-group row">
                  <label for="max_viewers" class="col-sm-3 col-form-label">
                    Max Concurrent Viewers <br>
                    <small class="text-muted">(0 = အကန့်အသတ်မရှိ Unlimited)</small>
                  </label>
                  <div class="col-sm-9">
                    <div class="input-group">
                      <input type="number" min="0" class="form-control" id="max_viewers" name="max_viewers" value="{{ old('max_viewers', $channel->max_viewers ?? 0) }}" placeholder="e.g. 500 (0 for unlimited)">
                    </div>
                    <div class="mt-2 d-flex align-items-center">
                      <span class="badge badge-info p-2 mr-2">
                        <i class="fa fa-users"></i> လက်ရှိ ကြည့်ရှုနေသူ (Active Viewers): <strong>{{ $channel->active_viewers }}</strong>
                      </span>
                      @if($channel->max_viewers > 0)
                        <span class="badge {{ $channel->is_full ? 'badge-danger' : 'badge-success' }} p-2">
                          {{ $channel->is_full ? 'Limit Reached (ပြည့်နေသည်)' : 'Available: ' . max(0, $channel->max_viewers - $channel->active_viewers) . ' slots left' }}
                        </span>
                      @endif
                    </div>
                    <small class="form-text text-muted">တပြိုင်နက်ကြည့်ရှုနိုင်မည့် အများဆုံးလူဦးရေ ကန့်သတ်ချက်။ ကန့်သတ်မထားလိုပါက 0 ထားပါ။</small>
                  </div>
                </div>

                <input class="btn btn-success" type="submit" value="Save"> 
              </fieldset>
            </form>
          </div>
        </div>

      </div>
      <!-- /.card-body -->
    </div>
    <!-- /.card -->
  </div>
  <!-- /.col -->
</div>
<!-- /.row -->
@endsection

@section('custom-js')
<script>
  $(function() {
    // Real-time text update
    $('#name').on('input', function() {
      var val = $(this).val() || '{{ $channel->name }}';
      $('.channel-title-yt-preview').text(val + ' - Live Sports Stream');
      $('.channel-owner-yt-preview').text(val);
    });

    // Real-time image preview
    var readURL = function(input) {
      if (input.files && input.files[0]) {
        var reader = new FileReader();
        reader.onload = function(e) {
          $('.avatar-preview-image').attr('src', e.target.result);
          $('.avatar-preview-avatar').attr('src', e.target.result);
        }
        reader.readAsDataURL(input.files[0]);
      }
    };

    $('.image-upload-preview').on('change', function() {
      readURL(this);
    });
  });
</script>
@stop