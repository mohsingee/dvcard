@extends('front.layout.default_layout')
@section('content')
<main class="app-content">
    <div class="app-title">
        <div>
            <h1><i class="fa fa-picture-o"></i> Profile Photo</h1>
        </div>
        <ul class="app-breadcrumb breadcrumb">
            <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
            <li class="breadcrumb-item"><a href="#">Profile Photo Setting</a></li>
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
        <div class="col-md-5 bg-white py-3 border">
            @foreach($user_data as $data)
            <form action="{{url('profilePhotoSave')}}" id="" method="post" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label class="control-label">Profile Photo <span class="text-danger">*</span></label>
                    <input class="form-control" type="file" name="image" autofocus required placeholder="Profession">
                </div>
                <b class="text-center"> Your Profile Photo </b>

                <div class="form-group  formGroupShadow mt-4">
                    <img src="{{asset('upload/userinformation/'.$data->image)}}" width="30%">
                </div>
                <button class="btn btn-primary" type="submit"><i class="fa fa-fw fa-lg fa-check-circle"></i>Update</button>
            </form>
            @endforeach
        </div>
    </div>
</main>
@stop
