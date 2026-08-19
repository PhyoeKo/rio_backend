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
          <h4 class="card-title">Edit Advertisement</h4>

          <nav aria-label="breadcrumb" class="mb-1">
            <ol class="breadcrumb">
              <li class="breadcrumb-item">
                <a href="{{ route('admin.index') }}">Dashboard</a>
              </li>
              <li class="breadcrumb-item">
                <a href="{{ route('ads.index') }}">Advertisement</a>
              </li>
              <li class="breadcrumb-item active" aria-current="page">Edit</li>
            </ol>
          </nav>
        </div>

        <div class="row">
          <div class="col-md-12">
            <form method="POST" action="{{ route('ads.update', $ads->id) }}" enctype="multipart/form-data">
              @csrf
              @method('PATCH')

              <fieldset>
                <input type="hidden" name="type" value="{{ $ads->type }}">
                <div class="row justify-content-md-center">
                  @if ($ads->image)
                    <div class="col col-md-3">
                        <!-- image -->
                        <div class="form-group">
                          <img src="{{ Storage::url($ads->image) }}" class="avatar img img-thumbnail" alt="avatar">
                          <h6>Select Cover Image...</h6>
                          <input type="file" name="image" class="image-upload" accept=".png, .jpg, .jpeg" />
                            @if($errors->has('image'))
                              <label class="error mt-2 text-danger">{{ $errors->first('image') }}</label>
                            @endif
                        </div>
                      </div>
                  @endif

                  @if ($ads->video_url)
                    <div class="col col-md-3">
                      <!-- video -->
                      <div class="form-group">
                        <video src="{{ Storage::url($ads->video_url) }}" width="200" height="auto" controls></video>
                        <h6>Select Ads Video...</h6>
                        <input type="file" name="video_url" class="image-upload" />
                          @if($errors->has('video_url'))
                            <label class="error mt-2 text-danger">{{ $errors->first('video_url') }}</label>
                          @endif
                      </div>
                    </div>
                  @endif
                </div>
                
                @if ($ads->video_url)
                  @component('components.textbox')
                    @slot('title', 'Video Duration (seconds)')  
                    @slot('name', 'video_duration')
                    @slot('placeholder', '')
                    @slot('value', $ads->video_duration)
                    @slot('type', 'number')
                    @slot('required', 'required')
                  @endcomponent
                @endif

                <div class="form-group">
                  <label style="font-weight: 600;">Description</label>
                  <textarea id="summernote" name="description" class="form-control">{{ old('description', $ads->description) }}</textarea>
                  @if($errors->has('description'))
                    <label class="error mt-2 text-danger">{{ $errors->first('description') }}</label>
                  @endif
                </div>

                <div class="form-group mb-4">
                  <label style="display: block; font-weight: 600; margin-bottom: 8px;">Ad Status</label>
                  <div class="d-flex align-items-center">
                    <label class="custom-switch" style="margin-right: 12px;">
                      <input type="checkbox" name="status" {{ $ads->status ? 'checked' : '' }} value="1">
                      <span class="slider"></span>
                    </label>
                    <span style="font-size: 14px; color: #64748b;">Show this advertisement in the end user app</span>
                  </div>
                </div>

                <div class="form-group mb-4">
                  <label style="display: block; font-weight: 600; margin-bottom: 8px;">Skip Enable / Disable</label>
                  <div class="d-flex align-items-center">
                    <label class="custom-switch" style="margin-right: 12px;">
                      <input type="checkbox" name="is_skippable" {{ $ads->is_skippable ? 'checked' : '' }} value="1">
                      <span class="slider"></span>
                    </label>
                    <span style="font-size: 14px; color: #64748b;">Allow users to skip this ad after 5 seconds</span>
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
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.16/dist/summernote-bs4.min.js"></script>
<script>
  $(function(){
    $('#summernote').summernote({
        placeholder: 'Enter Content Details',
        tabsize: 2,
        height: 300,
        toolbar: [
          ['style', ['style']],
          ['font', ['bold', 'underline', 'clear']],
          ['color', ['color']],
          ['para', ['ul', 'ol', 'paragraph']],
          ['table', ['table']],
          ['view', ['fullscreen', 'codeview', 'help']]
        ]
    });

  });
</script>
@endsection