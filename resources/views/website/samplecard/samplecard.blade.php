@extends('website.layout.default_layout')
@section('content')
@foreach($banner_data as $banner)
<div class="howitworks" style="background-image: url({{asset('upload/banner/'.$banner->image)}});">
    <div class="container">
        <div class="row px-2 justify-content-center">
            <div class="col-sm-5 text-white text-center">
                <div class="howtitle ">
                    Sample VCard
                </div>
            </div>
        </div>
    </div>
</div>
@endforeach

<div class="container">
    <div class="row mt-5 justify-content-center">
        @foreach($theme_data as $data)
        <div class="col-sm-4 text-center">

            <img src="{{asset('upload/theme/'.$data->image)}}" width="100%">

            <div class="col-sm-10 mt-3">
                <label class="control-label" for="theme_name{{$data->slug}}"><b>{{$data->theme_name}}</b></label>
            </div>


            <br>
            <br>
        </div>
        
        @endforeach

    </div>
</div>


@stop
