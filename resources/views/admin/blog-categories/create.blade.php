@extends('admin.layouts.master')

@section('plugin-css')
 
@stop

@section('container')
<div class="row grid-margin">
  <div class="col-lg-12">
    <div class="card">
      <div class="card-body">
        <div class="d-flex align-items-center justify-content-between">
          <h4 class="card-title">Add New Blog Category</h4>

          <nav aria-label="breadcrumb" class="mb-1">
            <ol class="breadcrumb">
              <li class="breadcrumb-item">
                <a href="{{ route('admin.index') }}">Dashboard</a>
              </li>
              <li class="breadcrumb-item">
                <a href="{{ route('blog-categories.index') }}">Blog Categories</a>
              </li>
              <li class="breadcrumb-item active" aria-current="page">Create</li>
            </ol>
          </nav>
        </div>

        <div class="row">
          <div class="col-md-12">
            <form method="POST" action="{{ route('blog-categories.store') }}">
              @csrf

              <fieldset>

                <!-- name -->
                @component('components.textbox')
                  @slot('title', 'Name *')  
                  @slot('name', 'name')
                  @slot('placeholder', 'Enter Category Name')
                  @slot('value','')
                  @slot('autofocus', 'autofocus')
                  @slot('required', 'required')
                @endcomponent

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
@endsection