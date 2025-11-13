@extends('front.layout.default_layout')
@section('content')

<link rel="stylesheet" href="{{asset('card/css/custom.css')}}" type="text/css">
<script>
    function couponcodeApply() {
        var coupon = $('#coupon').val();
        $.ajax({
            url: 'checkCoupenApply',
            type: "GET",
            data: "coupon=" + coupon,
            success: function(data) {
                $('#percentage').val(data['percentage']);
                $('#total_amount').val(data['total_amount']);
                $('#discount').val(data['discount']);
                $('#final_amount').val(data['final_amount']);
                $('#coupon_code').val(data['coupon_code']);
                $('#coupenApply').val(data['coupenApply']);
                $('#coupen_text').html(data['text']);
                $('#total_amount1').html(data['final_amount']);
                $('#discount1').html(data['discount']);
                $('#percentage1').html(data['percentage']);
            }
        });
    }

</script>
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
    $visitUri = "https://digivisitingcards.com/visitingCard/".Auth::user()->visitor_id;
    $vistiURL = str_replace(' ', '%20', $visitUri);
?>

<main class="app-content">
    <div class="app-title">
        <div>
            <h1><i class="fa fa-credit-card-alt"></i> Payment</h1>
        </div>
        <ul class="app-breadcrumb breadcrumb">
            <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
            <li class="breadcrumb-item"><a href="#">Payment Setting </a></li>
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


   
    <div class="container row ">
        @if($payment_status == "TXN_SUCCESS")
        <div class="col-12 bg-white py-4 px-4">
            <div>
                <i class="fa fa-check fa-3x text-success" aria-hidden="true"></i><b class="fa-2x"> Your Payment Is Done at
                    <?php
                    $date=strtotime($payment_date);
                    echo  date("d-m-Y", $date);
                    ?>

                </b>
            </div>
            <div class="row mt-3">

                <div class="col-12">
                    <input type="text" readonly value="{{$vistiURL}}" class="form-control mt-2" id="myInput">
                </div>
                <div class="col-12"><button onclick="myFunction()" class="btn btn-primary mt-2">Get Share Link</button></div>

            </div>
            <div class="row mt-3">
                <div class="col-2 mt-3 text-center">
                    <a onclick="myFunction()" href="whatsapp://send?text={{$vistiURL}}" >
                        <div class="icon-i whiteblueicon rounded-circle text-white">
                            <i class="fa fa-whatsapp" aria-hidden="true"></i>
                        </div>
                        <div class="whiteblueiconlabel">
                            Whatapp
                        </div>
                    </a>
                </div>
                <div class="col-2 mt-3 text-center">
                    <a onclick="myFunction()" href="https://www.facebook.com/" target="_blank">
                        <div class="icon-i whiteblueicon rounded-circle text-white">
                            <i class="fa fa-facebook" aria-hidden="true"></i>
                        </div>
                        <div class="whiteblueiconlabel">
                            Facebook
                        </div>
                    </a>
                </div>
                <div class="col-2 mt-3 text-center">
                    <a onclick="myFunction()" href="https://www.instagram.com/" target="_blank">
                        <div class="icon-i whiteblueicon rounded-circle text-white">
                            <i class="fa fa-instagram" aria-hidden="true"></i>
                        </div>
                        <div class="whiteblueiconlabel">
                            Instagram
                        </div>
                    </a>
                </div>
                <div class="col-2 mt-3 text-center">
                    <a onclick="myFunction()" href="https://in.linkedin.com/" target="_blank">
                        <div class="icon-i whiteblueicon rounded-circle text-white">
                            <i class="fa fa-linkedin" aria-hidden="true"></i>
                        </div>
                        <div class="whiteblueiconlabel">
                            Linkdin
                        </div>
                    </a>
                </div>
                <div class="col-2 mt-3 text-center">
                    <a onclick="myFunction()" href="sms:?body={{$vistiURL}}" target="_blank">
                        <div class="icon-i whiteblueicon rounded-circle text-white">
                            <i class="fa fa-envelope-o" aria-hidden="true"></i>
                        </div>
                        <div class="whiteblueiconlabel">
                            Message
                        </div>
                    </a>
                </div>
            </div>




        </div>

        @else

        <?php 
            
                $final_amount = $total_amount; 
                $discount = 0; 
                $coupon_code = 0; 
            ?>

        <form id="regForm" action="{{url('paymentNow')}}" class="w-100" method="post">
             @csrf
            <input type="hidden" name="total_amount" value="{{$total_amount}}" id="total_amount">
            <input type="hidden" name="total_amount" value="{{$total_amount}}" id="total_amount">
            <input type="hidden" name="final_amount" value="{{$final_amount}}" id="final_amount">
            <input type="hidden" name="discount" value="{{$discount}}" id="discount">
            <input type="hidden" name="coupon_code" value="{{$coupon_code}}" id="coupon_code">
            <input type="hidden" name="coupenApply" id="coupenApply">
            <input type="hidden" name="coupon_type" id="coupon_type">


            <div class="col-sm-6 bg-white py-3">

                <div class="p-2 border">
                    <div class="h5 m-0 pb-2 ">Coupon</div>
                    <div class="input-group  d-flex border-bottom " style="border-color:black!important;">
                        <input placeholder="Coupon Code" type="text" class="form-control border-0  shadow-none deliveryPlace m-0 font-weight-normal  h-100" name="coupon_code" id="coupon">
                        <span class="btn input-group-addon text-right checkDel rounded-0 bg-transparent border-0" style="color:black;font-weight:bold;" onclick="couponcodeApply()">Apply</span>
                    </div>
                    <div id="coupen_text">

                    </div>

                    <table class="table  table-striped table-bordered mt-4" cellspacing="0" style="width:100%;">
                        <tbody>

                            <tr>
                                <th>Amount (RS.)</th>
                                <td>{{$total_amount}}</td>
                            </tr>

                            <tr>
                                <th>Discount <span id="percentage1"></span>%</th>
                                <td>
                                    <div id="discount1">{{$discount}}</div>
                                </td>
                            </tr>

                            <tr>
                                <th>Total Amount (RS.) </th>
                                <td>
                                    <div id="total_amount1">{{$total_amount}}</div>
                                </td>
                            </tr>

                        </tbody>
                    </table>

                    <!--<div class="h5 m-0 pb-2 mt-3">Amount (RS.)</div>
                    <div id="total_amount1">{{$total_amount}} RS.</div>
                    <div class="h5 m-0 pb-2 mt-3">Discount  <span id="percentage1"></span>% </div>
                    <div id="discount1">{{$discount}} RS.</div>-->
                    <div class="mt-3">
                        <input type="submit" value="Process to Checkout" class="btn-primary btn">
                    </div>
                    <div id="discount">

                    </div>

                </div>







                @endif
            </div>
        </form>
    </div>

</main>
@stop
