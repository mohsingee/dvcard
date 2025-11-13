@extends('website.layout.default_layout')
@section('content')
@foreach($banner_data as $banner)
<div class="howitworks" style="background-image: url({{asset('upload/banner/'.$banner->image)}});">
    <div class="container">
        <div class="row px-2 justify-content-center">
            <div class="col-sm-5 text-white text-center">
                <div class="howtitle ">
                    vCard Features
                </div>
            </div>
        </div>
    </div>
</div>
@endforeach

<div class="container">
    <div class="row justify-content-center">
        <div class="col-sm-5 text-center">
            <div class="service_text pt-5 ">Do I need a Digital Business Card ?</div>
            <div>
                <i class="fa fa-minus text_custom1" aria-hidden="true"></i>
                <i class="fa fa-circle text_custom1" aria-hidden="true"></i>
                <i class="fa fa-circle text_custom1" aria-hidden="true"></i>
                <i class="fa fa-circle text_custom1" aria-hidden="true"></i>
                <i class="fa fa-minus text_custom1" aria-hidden="true"></i>
            </div>
        </div>
        <div class="col-sm-12 text-center">
            In today's competitive business world, not having your contact information in your prospect's phone is actually a business loss. .
        </div>
    </div>
</div>
<div class="container-fluid pb-5">
    <?php 
        $i = 1;

    ?>
    <div class="row">
         @foreach($vcard_data as $data)
         @if($i % 2 == 0)

         <div class="col-md-6 mt-5 ">
            <div class="row bg_xoom py-3 px-3 text-center">
                <h4 class="text-center text-white px-5 ml-2"><b>{{$data->title}}</b></h4>
            </div>
            <div class="row mt-3 justify-content-center">
                <div class="col-sm-10 mt-4">
                    <h6 class="py-3">Your recipients can use CLICK TO CALL feature to make a call. Isn't it a business opportunity when your customers can easily reach you?</h6>
                    <iframe width="100%" height="352px" src="https://www.youtube.com/embed/GToktnitcNU" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>
                </div>
            </div>

        </div>
        
        @else

        <div class="col-md-6 mt-5">
            <div class="row bg_bitcoin py-3 px-3 text-center">
                <h4 class="text-center text-white px-5 ml-4"><b>{{$data->title}}</b></h4>

            </div>
            <div class="row mt-3 justify-content-center">
                <div class="col-sm-10 mt-4">
                    <h6 class="py-3"><?php echo $data->description; ?></h6>
                    <iframe width="100%" height="350px" src="{{$data->video_link}}" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>
                </div>
            </div>
        </div>

        
        @endif
        <?php $i++; ?>
        @endforeach
    </div>
</div>

@stop
