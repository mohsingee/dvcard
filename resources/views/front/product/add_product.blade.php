@extends('front.layout.default_layout')
@section('content')
<main class="app-content">
    <div class="app-title">
        <div>
            <h1><i class="fa fa-tree"></i> Add Product</h1>
        </div>
        <ul class="app-breadcrumb breadcrumb">
            <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
            <li class="breadcrumb-item"><a href="#">Product Setting</a></li>
        </ul>
    </div>

    @if (count($errors) > 0)
    <div class="alert alert-danger">
        <a href="#" class="close" data-dismiss="alert" aria-label="close">×</a>
        <ul>
            @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
    <div class="flash-message">
        @foreach (['danger', 'warning', 'success', 'info'] as $msg)
        @if(Session::has('alert-' . $msg))

        <p class="alert alert-{{ $msg }}">{{ Session::get('alert-' . $msg) }}
            <a href="#" class="close" data-dismiss="alert" aria-label="close">×</a>
        </p>
        @endif
        @endforeach
    </div>
    <div class="row">
        <div class="col-sm-5 bg-white py-3 border">

            <form action="{{url('productSave')}}" id="" method="post" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label class="control-label"> Title<span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="title" required placeholder="Title">
                    
                </div>
                <div class="form-group">
                    <label class="control-label">Heading Image<span class="text-danger">*</span></label>
                    <input type="file" class="form-control" name="head_image" required>
                </div>
                
                <div class="form-group">
                    <label class="control-label">Multipal Image<span class="text-danger">*</span></label>
                    <input type="file" class="form-control" name="mul_image[]" multiple required>
                </div>
                
                <div class="form-group">
                    <label class="control-label">Description<span class="text-danger">*</span></label>
                    <textarea name="description" placeholder="Description" required class="form-control"></textarea>
                </div>
                <div class="form-group">
                    <label class="control-label">Product Link (Use - https ya http://)<span class="text-danger">*</span></label>
                    <input type="url" required name="links" class="form-control" placeholder="Product Link">
                </div>

                <button class="btn btn-primary" type="submit"><i class="fa fa-fw fa-lg fa-check-circle"></i>Save</button>
            </form>
        </div>
    </div>
</main>
@stop
