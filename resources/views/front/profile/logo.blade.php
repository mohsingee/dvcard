@extends('front.layout.default_layout')
@section('content')
<main class="app-content">
    <div class="app-title">
        <div>
            <h1><i class="fa fa-copyright"></i> Company Profile</h1>
        </div>
        <ul class="app-breadcrumb breadcrumb">
            <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
            <li class="breadcrumb-item"><a href="#">Company Profile Setting</a></li>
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
            @foreach($users_data as $data)
            <form action="{{url('companyLogoSave')}}" id="" method="post" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label class="control-label">Company Name <span class="text-danger">*</span></label>
                    <input class="form-control" type="text" name="company_name" autofocus required placeholder="First Name" value="{{$data->company_name}}">
                </div>
                <div class="form-group">
                    <label class="control-label">Website (use: https:// e.g. http://www.abc.com)<span class="text-danger">*</span></label>
                    <input type="url" class="form-control" placeholder="Website(use: https:// e.g. http://www.abc.com)" name="website_url" value="{{$data->website_url}}">
                </div>
                <div class="form-group">
                    <label class="control-label">Address<span class="text-danger">*</span></label>
                    <textarea class="form-control" rows="5" cols="10" placeholder="Address" name="address">{{$data->address}}</textarea>
                </div>
                <div class="form-group">
                    <label class="control-label">Company Logo<span class="text-danger">*</span></label>
                    <input class="form-control" type="file" id="fileupload" class="text-center" name="logo" >
                </div>
                <b class="text-center"> Your Profile Picture </b>
                <div class="form-group  formGroupShadow mt-4">
                    <img src="{{asset('upload/userinformation/'.$data->logo)}}" width="30%">
                </div>
                <button class="btn btn-primary" type="submit"><i class="fa fa-fw fa-lg fa-check-circle"></i>Update</button>
            </form>
            @endforeach
        </div>
    </div>
</main>
@stop
