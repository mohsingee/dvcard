@extends('front.layout.default_layout')
@section('content')
<main class="app-content">
    <div class="app-title">
       <div>
            <h1><i class="fa fa-rss"></i> Edit Social Links</h1>
        </div>
        <ul class="app-breadcrumb breadcrumb">
            <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
            <li class="breadcrumb-item"><a href="#">Social Links Setting</a></li>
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
            @foreach($socialLinks_data as $data)
            <form action="{{url('socialLinkEditSave')}}" id="" method="post" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="sociallink_id" value="{{$data->sociallink_id}}">
                <div class="form-group">
                    <label class="control-label">Social Title<span class="text-danger">*</span></label>
                    <select class="form-control " name="link_id" required>

                        <option value=""> -- Select Field -- </option>
                        @foreach($link_data as $link)
                        <option value="{{$link->link_id}}" {{$link->link_id == $data->link_id ? 'selected' : ''}}> {{$link->link_name}}</option>
                        @endforeach

                    </select>
                </div>
                <div class="form-group">
                    <label class="control-label">Social Link<span class="text-danger">*</span></label>
                    <input type="url" class="form-control" name="url" required placeholder="Url With http://" value="{{$data->url}}">
                </div>
                <button class="btn btn-primary" type="submit"><i class="fa fa-fw fa-lg fa-check-circle"></i>Update</button>
            </form>
            @endforeach

        </div>
    </div>
</main>
@stop
