@extends('front.layout.card_default_layout')
@section('content')
<script>
    function myFunction() {
        var copyText = document.getElementById("myInput");
        copyText.select();
        copyText.setSelectionRange(0, 99999)
        document.execCommand("copy");
        alert("Your Profile Link has been Copy.");
    }

</script>
<?php
    $visitUri = "https://digivisitingcards.com/visitingCard/".$visitor_id;
    $vistiURL = str_replace(' ', '%20', $visitUri);
?>

<div class="goldshade_background px-2 py-2">
    <div class="container-fluid">
        <div class="row justify-content-center">
            <div class="col-sm-4 gold-border col-12 rounded-7 shadow-sm bg-white ">
                @foreach($user_info as $info)
                <div class="col-12 py-4 ">
                    <div class="row">
                        <div class="text-center col-4 d-flax align-self-center">
                            <?php 
                        
                        $image = $info->image;
                        
                        if($image != "")
                        {
                            ?>
                            <img src="{{asset('upload/userinformation/'.$image)}}" width="120px" class="rounded-circle shadow-sm">

                            <?php
                        }
                        else
                        {
                            ?>
                            <img src="{{asset('card/img/user.png')}}" width="120px" class="rounded-circle shadow-sm">
                            <?php
                        }
                        
                        ?>
                        </div>
                        <div class="col-8 ">
                            <h5 class="text-center gold_text mt-2">{{$info->first_name}} {{$info->last_name}}</h5>
                            <h6 class="text-dark text-center"><b>( {{$info->profession}} )</b></h6>
                            <div class="text-center gold_text font-weight-bold">
                                <?php echo $info->description; ?>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
                @foreach($user_info as $info)
                <div class="mb-3 mt-3 py-2 gold_black px-2 gold-border-2">
                    <b> Contact</b>
                </div>
                @endforeach
                <div class="container">
                    <div class="row justify-content-center">
                        @foreach($user_info as $info)
                        <div class="col-3 mt-3 text-center">
                            <a href="tel:{{$info->contact}}">
                                <div class="icon-i goldshadeicon rounded-circle text-white">
                                    <i class="fa fa-phone" aria-hidden="true"></i>
                                </div>
                                <div class="goldshadeiconlabel">
                                    Calls
                                </div>
                            </a>
                        </div>
                        @endforeach

                        @foreach($user_info as $info)
                        @if($info->website_url != "")
                        <div class="col-3 mt-3 text-center">
                            <a href="{{$info->website_url}}" target="_blank">
                                <div class="icon-i goldshadeicon rounded-circle text-white">
                                    <i class="fa fa-globe" aria-hidden="true"></i>
                                </div>
                                <div class="goldshadeiconlabel">
                                    Website
                                </div>
                            </a>
                        </div>
                        @endif
                        @endforeach

                        @foreach($user_info as $info)
                        <div class="col-3 mt-3 text-center">
                            <a href="mailto:{{$info->email}}" target="_blank">
                                <div class="icon-i goldshadeicon rounded-circle text-white">
                                    <i class="fa fa-envelope-o" aria-hidden="true"></i>
                                </div>
                                <div class="goldshadeiconlabel">
                                    Email
                                </div>
                            </a>
                        </div>
                        @endforeach

                        @foreach($user_info as $info)
                        <div class="col-3 mt-3 text-center">
                            <a href="https://api.whatsapp.com/send?phone={{$info->whatapp_contact}}" target="_blank">

                                <div class="icon-i goldshadeicon rounded-circle text-white">
                                    <i class="fa fa-whatsapp" aria-hidden="true"></i>
                                </div>
                                <div class="goldshadeiconlabel">
                                    Whatapp
                                </div>
                            </a>
                        </div>
                        @endforeach

                        @foreach($socialLink_data as $social)
                        <div class="col-3 mt-3 text-center">
                            <a href="{{$social->url}}" target="_blank">
                                <div class="icon-i goldshadeicon rounded-circle text-white">
                                    <img src="{{asset('upload/link/'.$social->image)}}" width="40px" class="rounded-circle" height="40px">
                                </div>
                                <div class="goldshadeiconlabel">
                                    {{$social->link_name}}
                                </div>
                            </a>
                        </div>
                        @endforeach
                    </div>
                </div>
                <div class="mb-3 mt-4 py-2 gold_black gold-border-2 px-2">
                    <b>Profile</b>
                </div>
                <div class="container">
                    <div class="row justify-content-center">
                        @if(!$achiv_info->isEmpty())
                        <div class="col-3 mt-3 text-center">
                            <a href="#" data-toggle="modal" data-target="#achievementModel">
                                <div class="icon-i goldshadeicon rounded-circle text-white">
                                    <i class="fa fa-trophy" aria-hidden="true"></i>
                                </div>
                                <div class="goldshadeiconlabel">
                                    Achievement
                                </div>
                            </a>
                        </div>
                        @endif
                        @if(!$exp_info->isEmpty())
                        <div class="col-3 mt-3 text-center">
                            <a href="#" data-toggle="modal" data-target="#experienceModel">
                                <div class="icon-i goldshadeicon rounded-circle text-white">
                                    <i class="fa fa-line-chart" aria-hidden="true"></i>
                                </div>
                                <div class="goldshadeiconlabel">
                                    Experience
                                </div>
                            </a>
                        </div>
                        @endif
                        @if(!$edu_info->isEmpty())
                        <div class="col-3 mt-3 text-center">
                            <a href="#" data-toggle="modal" data-target="#educationModel">
                                <div class="icon-i goldshadeicon rounded-circle text-white">
                                    <i class="fa fa-graduation-cap" aria-hidden="true"></i>
                                </div>
                                <div class="goldshadeiconlabel">
                                    Education
                                </div>
                            </a>
                        </div>
                        @endif
                        @if(!$skil_info->isEmpty())
                        <div class="col-3 mt-3  text-center">
                            <a href="#" data-toggle="modal" data-target="#skillsModel">
                                <div class="icon-i goldshadeicon rounded-circle text-white">
                                    <i class="fa fa-area-chart" aria-hidden="true"></i>
                                </div>
                                <div class="goldshadeiconlabel">
                                    Skills
                                </div>
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
                @if(!$payment_info->isEmpty())
                <div class="mb-3 mt-4 py-2 gold_black gold-border-2 px-2">
                    <b>Payment</b>
                </div>
                <div class="container">
                    <div class="row justify-content-center">
                        @foreach($payment_info as $social)
                        @if($social->url != "")
                        <div class="col-3 mt-3 text-center">
                            <a href="{{$social->url}}" target="_blank">
                                <div class="icon-i goldshadeicon rounded-circle text-white">
                                    <img src="{{asset('upload/payment/'.$social->image)}}" width="40px" class="rounded-circle" height="40px">
                                </div>
                                <div class="goldshadeiconlabel">
                                    {{$social->link_name}}
                                </div>
                            </a>
                        </div>
                        @else
                         <div class="col-3 mt-3 text-center">
                             <a href="#" data-toggle="modal" data-target="#{{$social->ifsc_code}}">
                                <div class="icon-i goldshadeicon rounded-circle text-white">
                                    <img src="{{asset('upload/payment/'.$social->image)}}" width="40px" class="rounded-circle" height="40px">
                                </div>
                                <div class="goldshadeiconlabel">
                                    {{$social->link_name}}
                                </div>
                            </a>
                        </div>
                        @endif
                        @endforeach
                    </div>
                </div>
                @endif
                @if(!$shoping_info->isEmpty())
                <div class="mb-3 mt-4 py-2 gold_black gold-border-2 px-2">
                    <b>Shopping Links</b>
                </div>
                <div class="container">
                    <div class="row justify-content-center">
                        @foreach($shoping_info as $social)
                        <div class="col-3 mt-3 text-center">
                            <a href="{{$social->url}}" target="_blank">
                                <div class="icon-i goldshadeicon rounded-circle text-white">
                                    <img src="{{asset('upload/shoping/'.$social->image)}}" width="40px" class="rounded-circle" height="40px">
                                </div>
                                <div class="goldshadeiconlabel">
                                    {{$social->link_name}}
                                </div>
                            </a>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endif
                @if(!$product_data->isEmpty())
                <div class="mb-3 mt-4 py-2 gold_black gold-border-2 px-2">
                    <b>Product</b>
                </div>

                <div class="container">
                    <div class="row justify-content-center">
                        @foreach($product_data as $product)
                        <div class="col-4 mt-3 text-center">
                            <a href="#" data-toggle="modal" data-target="#{{$product->_token.$product->product_id}}">
                                <div>
                                    <img src="{{asset('upload/product/'.$product->head_image)}}" width="100%">
                                </div>
                                <div class="whiteblueiconlabel mt-1">
                                    {{$product->title}}
                                </div>
                            </a>
                        </div>
                        @endforeach
                    </div>

                </div>
                @endif


                <div class="mb-3 mt-4 py-2 gold_black gold-border-2 px-2">
                    <b>Company</b>
                </div>
                <div class="container">
                    @foreach($user_info as $info)
                    <div class="row justify-content-center">
                        <div class="col-4 mt-3 ">
                            <div class="goldshadeiconlabel">
                                Name
                            </div>
                        </div>
                        <div class="col-8 mt-3 ">
                            <div class="goldshadeiconlabel">
                                {{$info->company_name}}
                            </div>
                        </div>
                    </div>
                    @if($info->website_url != "")
                    <div class="row justify-content-center">
                        <div class="col-4 mt-3 ">
                            <div class="goldshadeiconlabel">
                                Website
                            </div>
                        </div>
                        <div class="col-8 mt-3 ">
                            <div class="goldshadeiconlabel">
                                {{$info->website_url}}
                            </div>
                        </div>
                    </div>
                    @endif
                    <div class="row justify-content-center">
                        <div class="col-4 mt-3">
                            <div class="goldshadeiconlabel">
                                Address
                            </div>
                        </div>
                        <div class="col-8 mt-3 r">
                            <div class="goldshadeiconlabel">
                                {{$info->address}}
                            </div>
                        </div>
                    </div>
                    <div class="row justify-content-center">
                        <div class="col-4 mt-3 ">
                            <div class="goldshadeiconlabel">
                                Logo
                            </div>
                        </div>
                        <div class="col-8 mt-3 ">
                            <img src="{{asset('upload/userinformation/'.$info->logo)}}" width="120px" class="rounded-circle shadow-sm">
                        </div>
                    </div>
                    @endforeach
                </div>
                <div class="mb-3 mt-4 py-2 gold_black gold-border-2 px-2">
                    <b>Card Share Links</b>
                </div>
                <div class="container">
                    <div class="row mt-3 justify-content-center">
                        <div class="col-12">
                            <input type="text" readonly value="{{$vistiURL}}" class="form-control mt-2" id="myInput">
                        </div>
                        <div class="col-3 mt-3 text-center">
                            <a onclick="myFunction()" href="#">
                                <div class="icon-i goldshadeicon rounded-circle text-white">
                                    <i class="fa fa-link" aria-hidden="true"></i>
                                </div>
                                <div class="goldshadeiconlabel">
                                    Copy Link
                                </div>
                            </a>
                        </div>
                        <div class="col-3 mt-3 text-center">
                            <a onclick="myFunction()" href="whatsapp://send?text={{$vistiURL}}">
                                <div class="icon-i goldshadeicon rounded-circle text-white">
                                    <i class="fa fa-whatsapp" aria-hidden="true"></i>
                                </div>
                                <div class="goldshadeiconlabel">
                                    Whatapp
                                </div>
                            </a>
                        </div>

                        <div class="col-3 mt-3 text-center">
                            <a onclick="myFunction()" href="https://www.facebook.com/" target="_blank">
                                <div class="icon-i goldshadeicon rounded-circle text-white">
                                    <i class="fa fa-facebook" aria-hidden="true"></i>
                                </div>
                                <div class="goldshadeiconlabel">
                                    Facebook
                                </div>
                            </a>
                        </div>
                        <div class="col-3 mt-3 text-center">
                            <a onclick="myFunction()" href="https://www.instagram.com/" target="_blank">
                                <div class="icon-i goldshadeicon rounded-circle text-white">
                                    <i class="fa fa-instagram" aria-hidden="true"></i>
                                </div>
                                <div class="goldshadeiconlabel">
                                    Instagram
                                </div>
                            </a>
                        </div>
                        <div class="col-3 mt-3 text-center">
                            <a onclick="myFunction()" href="https://in.linkedin.com/" target="_blank">
                                <div class="icon-i goldshadeicon rounded-circle text-white">
                                    <i class="fa fa-linkedin" aria-hidden="true"></i>
                                </div>
                                <div class="goldshadeiconlabel">
                                    Linkdin
                                </div>
                            </a>
                        </div>
                        <div class="col-3 mt-3 text-center">
                            <a onclick="myFunction()" href="sms:?body={{$vistiURL}}" target="_blank">
                                <div class="icon-i goldshadeicon rounded-circle text-white">
                                    <i class="fa fa-envelope-o" aria-hidden="true"></i>
                                </div>
                                <div class="goldshadeiconlabel">
                                    Message
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="mb-3 mt-4 py-2 goldshadeicon px-2">
                    <div class="row justify-content-center">
                        <div class="col-12 text-center ">
                            <a href="http://digivisitingcards.com/" target="_blank" class="text-white"><b>Powered by @ digivcard.com</b></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>



</div>

<!-- Model System-->

<!-- Achievment Model-->
<div class="modal fade" id="achievementModel" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Achievement</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>

            <div class="modal-body">
                <ul>
                    @foreach($achiv_info as $achiv)
                    <li class="mt-3">
                        <div><b>Title : {{$achiv->achievement_name}}</b></div>
                        <div><b>Detail : </b><?php echo $achiv->achievement_description; ?></div>
                    </li>
                    @endforeach

                </ul>

            </div>


        </div>
    </div>
</div>
<!-- Experience Model-->
<div class="modal fade" id="experienceModel" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Experience</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <ul>
                    @foreach($exp_info as $exp)
                    <li class="mt-3">
                        <div><b>Title : {{$exp->name}}</b></div>
                        <div><b>Duration : {{$exp->duration}}</b></div>
                        <div><b>Detail : </b><?php echo $exp->description; ?></div>
                    </li>
                    @endforeach
                </ul>
            </div>

        </div>
    </div>
</div>
<!-- Education Model-->
<div class="modal fade" id="educationModel" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Education</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <ul>
                    @foreach($edu_info as $edu)
                    <li class="mt-3">
                        <div><b>Title : {{$edu->title}}</b></div>
                        <div><b>Duration : {{$edu->duraction}}</b></div>
                        <div><b>Detail : </b><?php echo $edu->description; ?></div>
                    </li>
                    @endforeach
                </ul>
            </div>

        </div>
    </div>
</div>

<!-- Skills Model-->
<div class="modal fade" id="skillsModel" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">Skills</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <ul>
                    @foreach($skil_info as $skil)
                    <li class="mt-3">
                        <div><b>Title : {{$skil->skil_name}}</b></div>
                        <div class="progress">
                            <div class="progress-bar progress-bar-striped" role="progressbar" style="width: {{$skil->skil_value}}%" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </li>
                    @endforeach

                </ul>
            </div>

        </div>
    </div>
</div>

<!--Multiple Product Module-->
@foreach($product_data as $product)
<div class="modal fade" id="{{$product->_token.$product->product_id}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">{{$product->title}}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div>
                    <?php              
                    $imgs = json_decode($product->mul_image);
                    $i = 1;
                    
                    ?>
                    <div id="carouselExampleControls" class="carousel slide" data-ride="carousel">
                              <div class="carousel-inner">
                                  @foreach($imgs as $val)
                                    <?php
                                    if($i == 1)
                                    {
                                        $act = "active";
                                    }
                                    else
                                    {
                                        $act ="";
                                    }
                                    ?>
                                    <div class="carousel-item {{$i==1?'active':''}}">
                                      <img src="{{asset('upload/product/'.$val)}}" width="100%" class="mt-1">
                                    </div>
                                    <?php $i++;?>
                                 @endforeach
                              </div>
                              <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="sr-only">Previous</span>
                              </a>
                              <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="sr-only">Next</span>
                              </a>
                            </div>
                    
                    
                    
                    
                    
                </div>
                <div class="mt-3">
                    <?php echo $product->description; ?>
                </div>
                <div class="mt-3">
                    <a href="{{$product->links}}" class="btn btn-primary" target="_blank">GO TO LINK</a>
                </div>
            </div>

        </div>
    </div>
</div>
@endforeach

<!--- Payment Model -->
@foreach($payment_info as $social)
@if($social->url == "")
<div class="modal fade" id="{{$social->ifsc_code}}" tabindex="-1" role="dialog" aria-labelledby="exampleModalCenterTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLongTitle">{{$social->link_name}}</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
               <table class="table  table-striped table-bordered" cellspacing="0" style="width:100%;">
                        <tbody>
                            <tr>
                                <th>Bank Name</th><td>{{$social->bank_name}}</td>
                            </tr>
                            <tr>
                                <th>Customer Name</th><td>{{$social->customer_name}}</td>
                            </tr>
                            <tr>
                                <th>IFSC Code</th><td>{{$social->ifsc_code}}</td>
                            </tr>
                            <tr>
                                <th>Account Number</th><td>{{$social->account_number}}</td>
                            </tr>
                            
                        </tbody>
            </div>

        </div>
    </div>
</div>
@endif
@endforeach




@stop
