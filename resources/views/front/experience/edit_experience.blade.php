@extends('front.layout.default_layout')
@section('content')
<main class="app-content">
    <div class="app-title">
        <div>
            <h1><i class="fa fa-line-chart"></i> Edit Experience</h1>
        </div>
        <ul class="app-breadcrumb breadcrumb">
            <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
            <li class="breadcrumb-item"><a href="#">Experience Setting</a></li>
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
            @foreach($experiences_data as $data)
            <form action="{{url('experienceEditSave')}}" id="" method="post" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="experience_id" value="{{$data->experience_id}}">
                <div class="form-group">
                    <label class="control-label">Experience Title<span class="text-danger">*</span></label>
                    <input class="form-control" type="text" name="name" autofocus required placeholder="Experience Title" value="{{$data->name}}">
                </div>
                <div class="form-group">
                    <label class="control-label">Experience Duration<span class="text-danger">*</span></label>
                    <input class="form-control" type="text" name="duration" autofocus required placeholder="Experience Duration" value="{{$data->duration}}">
                </div>
                <div class="form-group">
                    <label class="control-label">Experience Description<span class="text-danger">*</span></label>
                    <textarea class="form-control" name="description" required placeholder="Experience Description" >{{$data->description}}</textarea>
                </div>
                <button class="btn btn-primary" type="submit"><i class="fa fa-fw fa-lg fa-check-circle"></i>Update</button>
            </form>
            @endforeach

        </div>
    </div>

</main>
@stop
