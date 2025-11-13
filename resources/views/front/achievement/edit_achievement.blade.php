@extends('front.layout.default_layout')
@section('content')
<main class="app-content">
    <div class="app-title">
       <div>
            <h1><i class="fa fa-trophy"></i> Edit Achievement</h1>
        </div>
        <ul class="app-breadcrumb breadcrumb">
            <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
            <li class="breadcrumb-item"><a href="#">Achievements Setting</a></li>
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
            @foreach($achievements_data as $data)
            <form action="{{url('achievementEditSave')}}" id="" method="post" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="achievement_id" value="{{$data->achievement_id}}">
                <div class="form-group">
                    <label class="control-label">Achievement Title<span class="text-danger">*</span></label>
                    <input class="form-control" type="text" name="achievement_name" autofocus required placeholder="Achievement Title" value="{{$data->achievement_name}}" >
                </div>
                <div class="form-group">
                    <label class="control-label">Achievement Description<span class="text-danger">*</span></label>
                    <textarea class="form-control" name="achievement_description" required placeholder="Achievement Description" >{{$data->achievement_description}}</textarea>
                </div>
                <button class="btn btn-primary" type="submit"><i class="fa fa-fw fa-lg fa-check-circle"></i>Update</button>
            </form>
            @endforeach

        </div>
    </div>
</main>
@stop
