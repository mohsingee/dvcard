@extends('front.layout.default_layout')
@section('content')
<main class="app-content">
    <div class="app-title">
        <div>
            <h1><i class="fa fa-user"></i> Edit User Password</h1>
        </div>
        <ul class="app-breadcrumb breadcrumb">
            <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
            <li class="breadcrumb-item"><a href="#"> User Password Setting</a></li>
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
           @foreach($users_data as $password)
            <form action="{{url('forgotPasswordSave')}}" id="" method="post" enctype="multipart/form-data">
                @csrf
               <input type="hidden" name="id" value="{{$password->id}}">
               <!-- <div class="form-group">
                    <label class="control-label"> Email </label>
                    <input class="form-control" value="{{$password->email}}" type="email" name="email" id="email" required>
                </div>-->
                <div class="form-group">
                    <label class="control-label"> Old Password</label>
                    <input type="password" class="form-control" name="oldpassword" id="oldpassword" placeholder="Old Password" required>
                </div>
                 <div class="form-group">
                    <label class="control-label"> New Password</label>
                    <input type="password" class="form-control" name="password" id="password" placeholder="New Password" required>
                </div>


                <button class="btn btn-primary" type="submit"><i class="fa fa-fw fa-lg fa-check-circle"></i>Save</button>
            </form>
            @endforeach
           

        </div>
    </div>
</main>
@stop
