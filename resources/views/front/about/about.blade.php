@extends('front.layout.default_layout')
@section('content')
<main class="app-content">
    <div class="app-title">
        <div>
            <h1><i class="fa fa-info-circle"></i> About Me</h1>
        </div>
        <ul class="app-breadcrumb breadcrumb">
            <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
            <li class="breadcrumb-item"><a href="#">About Me Setting</a></li>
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
            <form action="{{url('aboutSave')}}" id="" method="post">
                @csrf
                <div class="form-group">
                    <label class="control-label">First Name <span class="text-danger">*</span></label>
                    <input class="form-control" type="text" name="first_name" autofocus required placeholder="First Name" value="{{$data->first_name}}">
                </div>
                <div class="form-group">
                    <label class="control-label">Last Name <span class="text-danger">*</span></label>
                    <input class="form-control" type="text" name="last_name" autofocus required placeholder="Last Name" value="{{$data->last_name}}">
                </div>
                <div class="form-group">
                    <label class="control-label">Profession <span class="text-danger">*</span></label>
                    <input class="form-control" type="text" name="profession" autofocus required placeholder="Profession" value="{{$data->profession}}">
                </div>
                <div class="form-group">
                    <label class="control-label">About Me <span class="text-danger">*</span></label>
                    <textarea class="form-control" name="description" required placeholder="About Me"> {{$data->description}}</textarea>
                </div>
                <button class="btn btn-primary" type="submit"><i class="fa fa-fw fa-lg fa-check-circle"></i>Update</button>
            </form>
            @endforeach

        </div>
    </div>



    <!-- SECTION 1 -->
    <section>
        <!--<div class="row">
            <div class="col-12 col-sm-10 offset-sm-1 col-md-8 offset-md-2 col-lg-6 offset-lg-3 col-xl-6 offset-xl-3 bg-light px-0 pb-4">



                <div class="profileSection px-4">



                    <div class="form-group  formGroupShadow mt-4">
                        <input type="text" class="form-control  border-0" placeholder="First Name" name="first_name" required value="{{$data->first_name}}">
                    </div>

                    <div class="form-group formGroupShadow mt-4">
                        <input type="text" class="form-control  border-0" placeholder="Last Name" name="last_name" required value="{{$data->last_name}}">
                    </div>


                    <div class="form-group formGroupShadow mt-4">
                        <input type="text" class="form-control  border-0" placeholder="Profession" name="profession" required value="{{$data->profession}}">
                    </div>





                    <div class="form-group formGroupShadow mt-4">

                        <textarea class="form-control  border-0" placeholder="About Me" name="description" required><?php echo $data->description; ?></textarea>

                    </div>

                    <div class="form-group formGroupShadow mt-4">
                        <input type="submit" class="form-control border-0" style="background-color:#449D44; color:white;">
                    </div>


                </div>



            </div>
        </div>-->
    </section>
    
</main>
@stop
