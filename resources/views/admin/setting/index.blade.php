@extends('admin.layouts.master')

@section('plugin-css')

@endsection

@section ('container')
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between">
          <h4 class="card-title">Setting</h4>

          <nav aria-label="breadcrumb" class="mb-1">
            <ol class="breadcrumb">
              <li class="breadcrumb-item">
                <a href="{{ route('admin.index') }}">Dashboard</a>
              </li>
              <li class="breadcrumb-item active" aria-current="page">Setting</li>
            </ol>
          </nav>
        </div>

        <div class="row">
          <div class="col-md-12">
              <div class="pt-3">
                <form method="POST" action="{{ route('setting.update', $data->id) }}">
                  @csrf
                  @method('PATCH')
        
                  <fieldset>
                      <div class="row">
                          <!-- Button 1 -->
                          <div class="col-12 mb-4">
                            <h5 class="font-weight-bold">Button 1 Configuration</h5>
                            <hr style="border-top: 1px solid #4f5b73;"/>
                            <div class="row review mt-3">
                                <div class="col-2">
                                    Label
                                </div>
                                <div class="col-10 setting-radio-layout">
                                    <input type="text" class="form-control setting-input" name="btn1_label" value="{{ $data->btn1_label ?? 'SBOTOP အကောင့်ဖွင့်ရန်' }}" required>
                                </div>
                            </div>
                            <div class="row review mt-3">
                                <div class="col-2">
                                    Redirect URL
                                </div>
                                <div class="col-10 setting-radio-layout">
                                    <input type="url" class="form-control setting-input" name="btn1_url" value="{{ $data->btn1_url ?? 'https://thesbo.live/footballinburmaMM' }}" required>
                                </div>
                            </div>
                            <div class="row review mt-3">
                                <div class="col-2">
                                    Status
                                </div>
                                <div class="col-10 setting-radio-layout">
                                    <div class="form-check">
                                        <label class="form-check-label">
                                            <input type="radio" class="form-check-input" name="btn1_enabled" id="btn1_enabled_on" value="1" @if($data->btn1_enabled ?? true) checked @endif>
                                            Active
                                        </label>
                                    </div>
                                    <div class="form-check ml-3">
                                        <label class="form-check-label">
                                            <input type="radio" class="form-check-input" name="btn1_enabled" id="btn1_enabled_off" value="0" @if(!($data->btn1_enabled ?? true)) checked @endif>
                                            Inactive
                                        </label>
                                    </div>
                                </div>
                            </div>
                          </div>

                          <!-- Button 2 -->
                          <div class="col-12 mb-2 mt-4">
                            <h5 class="font-weight-bold">Button 2 Configuration</h5>
                            <hr style="border-top: 1px solid #4f5b73;"/>
                            <div class="row review mt-3">
                                <div class="col-2">
                                    Label
                                </div>
                                <div class="col-10 setting-radio-layout">
                                    <input type="text" class="form-control setting-input" name="btn2_label" value="{{ $data->btn2_label ?? 'မုန့်ဖိုးပေးရန်' }}" required>
                                </div>
                            </div>
                            <div class="row review mt-3">
                                <div class="col-2">
                                    Redirect URL
                                </div>
                                <div class="col-10 setting-radio-layout">
                                    <input type="url" class="form-control setting-input" name="btn2_url" value="{{ $data->btn2_url ?? 'https://motephoe.com/live/nolan2026' }}" required>
                                </div>
                            </div>
                            <div class="row review mt-3">
                                <div class="col-2">
                                    Status
                                </div>
                                <div class="col-10 setting-radio-layout">
                                    <div class="form-check">
                                        <label class="form-check-label">
                                            <input type="radio" class="form-check-input" name="btn2_enabled" id="btn2_enabled_on" value="1" @if($data->btn2_enabled ?? true) checked @endif>
                                            Active
                                        </label>
                                    </div>
                                    <div class="form-check ml-3">
                                        <label class="form-check-label">
                                            <input type="radio" class="form-check-input" name="btn2_enabled" id="btn2_enabled_off" value="0" @if(!($data->btn2_enabled ?? true)) checked @endif>
                                            Inactive
                                        </label>
                                    </div>
                                </div>
                            </div>
                          </div>

                          <!-- Button 3 (Telegram) -->
                          <div class="col-12 mb-2 mt-4">
                            <h5 class="font-weight-bold">Button 3 Configuration (Telegram)</h5>
                            <hr style="border-top: 1px solid #4f5b73;"/>
                            <div class="row review mt-3">
                                <div class="col-2">
                                    Label
                                </div>
                                <div class="col-10 setting-radio-layout">
                                    <input type="text" class="form-control setting-input" name="btn3_label" value="{{ $data->btn3_label ?? 'Telegram' }}" required>
                                </div>
                            </div>
                            <div class="row review mt-3">
                                <div class="col-2">
                                    Telegram ID
                                </div>
                                <div class="col-10 setting-radio-layout">
                                    <input type="text" class="form-control setting-input" name="btn3_telegram_id" value="{{ $data->btn3_telegram_id ?? '' }}" placeholder="e.g. fibsports or +959123456789">
                                    <small class="form-text text-muted mt-1">Enter Telegram username (without @) or phone number. This will open as t.me/username</small>
                                </div>
                            </div>
                            <div class="row review mt-3">
                                <div class="col-2">
                                    Status
                                </div>
                                <div class="col-10 setting-radio-layout">
                                    <div class="form-check">
                                        <label class="form-check-label">
                                            <input type="radio" class="form-check-input" name="btn3_enabled" id="btn3_enabled_on" value="1" @if($data->btn3_enabled ?? false) checked @endif>
                                            Active
                                        </label>
                                    </div>
                                    <div class="form-check ml-3">
                                        <label class="form-check-label">
                                            <input type="radio" class="form-check-input" name="btn3_enabled" id="btn3_enabled_off" value="0" @if(!($data->btn3_enabled ?? false)) checked @endif>
                                            Inactive
                                        </label>
                                    </div>
                                </div>
                            </div>
                          </div>

                          <!-- API Provider -->
                          <div class="col-12 mb-2 mt-4">
                            <h5 class="font-weight-bold">Football API Provider</h5>
                            <hr style="border-top: 1px solid #4f5b73;"/>
                            <div class="row review mt-3">
                                <div class="col-2">
                                    Provider Selection
                                </div>
                                <div class="col-10 setting-radio-layout">
                                    <div class="form-check">
                                        <label class="form-check-label">
                                            <input type="radio" class="form-check-input" name="api_provider" value="htay" @if(($data->api_provider ?? 'htay') == 'htay') checked @endif>
                                            Htay API (Default)
                                        </label>
                                    </div>
                                    <div class="form-check ml-3">
                                        <label class="form-check-label">
                                            <input type="radio" class="form-check-input" name="api_provider" value="readerhub" @if(($data->api_provider ?? 'htay') == 'readerhub') checked @endif>
                                            ReaderHub API
                                        </label>
                                    </div>
                                    <small class="form-text text-muted mt-1 d-block w-100">Select which API to fetch football matches from.</small>
                                </div>
                            </div>
                          </div>

                          <!-- Htay API -->
                          <div class="col-12 mb-4 mt-4">
                            <h5 class="font-weight-bold">Htay API Configuration</h5>
                            <hr style="border-top: 1px solid #4f5b73;"/>
                            <div class="row review mt-3">
                                <div class="col-2">
                                    Htay API Key
                                </div>
                                <div class="col-10 setting-radio-layout">
                                    <input type="text" class="form-control setting-input" name="htay_api_key" value="{{ $data->htay_api_key ?? 'ClHpMUTsSXUtpgmc2pLEoWSfJtJlBVp4' }}" required>
                                </div>
                            </div>
                          </div>
                      </div>
                  </fieldset>
        
                  <input class="btn btn-success mt-4" type="submit" value="Save"> 
                </form>
              </div>
          </div>
        </div>
      </div>
      <!-- /.card-body -->
    </div>
    <!-- /.card -->
  </div>
  <!-- /.col -->
</div>
@endsection

@section('plugin-js')

@endsection

@section('custom-js')

<script>
  $(function () {
  });
</script>
@endsection