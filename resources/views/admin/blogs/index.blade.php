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
          <h4 class="card-title">Blog</h4>

          <nav aria-label="breadcrumb" class="mb-1">
            <ol class="breadcrumb">
              <li class="breadcrumb-item">
                <a href="{{ route('admin.index') }}">Dashboard</a>
              </li>
              <li class="breadcrumb-item active" aria-current="page">Blog</li>
            </ol>
          </nav>
        </div>

        <form action="{{ route('blogs.index') }}" method="GET">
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
                    <th>Title</th>
                    <th>Category</th>
                    <th>Date</th>
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($data as $index => $item)
                  <tr>
                    <td>{{ $index + 1}}</td>
                    <td>
                      <div class="preview-thumbnail">
                        <img src="{{ asset(Storage::url($item->image)) }}" alt="image" class="img-sm profile-pic"> 
                      </div>
                    </td>
                    <td>{{ $item->title }}</td>
                    <td>{{ $item->category == 'daily_news' ? 'နေ့စဉ်သတင်း' : ($item->category == 'translated_articles' ? 'ဘာသာပြန်ဆောင်းပါးများ' : 'နေ့စဉ်သတင်း') }}</td>
                    <td>{{ $item->date }}</td>
                    <td>
                      <a href="{{ route('blogs.show', $item) }}" class="btn btn-icons btn-light">
                        <span class="fa fa-eye fa-lg text-primary"></span>
                      </a>
                      <a href="{{ route('blogs.noti', $item->id) }}" class="btn btn-icons btn-light">
                        <span class="fa fa-bell fa-lg text-warning"></span>
                      </a>
                      <button class="btn btn-light" data-toggle="modal" data-target="#delete-blog-{{$item->id}}">
                        <span class="fa fa-trash fa-lg text-danger"></span>
                      </button>
                      <!-- Delete Modal -->
                      <div class="modal fade" id="delete-blog-{{$item->id}}" tabindex="-1" role="dialog" aria-labelledby="Add New" aria-hidden="true">
                        <div class="modal-dialog" role="document">
                          <div class="modal-content">
                            <div class="modal-header">
                              <h5 class="modal-title">Confirmation!</h5>
                              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                              </button>
                            </div>
                            <form action="{{ route('blogs.destroy', $item) }}" method="POST" class="d-inline">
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

<a href="{{ route('blogs.create') }}" class="btn-float-add" title="Add New Blog">
  <i class="fa fa-plus"></i>
</a>
@endsection

@section('plugin-js')

@endsection

@section('custom-js')

<script>
  $(function () {
   

  });
</script>
@endsection