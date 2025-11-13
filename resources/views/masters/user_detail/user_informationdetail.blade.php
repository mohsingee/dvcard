@extends('masters.layout.default_layout')
@section('content')
<main class="app-content">
    <div class="app-title">
        <div>
            <h1><i class="fa fa-user"></i> &nbsp; User Information Details</h1>
        </div>
    </div>
    <div class="row bg-white py-3">
        <div class="col-md-12">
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
            <div class="card-box">
                @foreach($users_data as $data)
                <div class="container">
                    <div class="row">
                        <div class="col-sm-2">
                            <b> Name : </b>
                        </div>
                        <div class="col-sm-4">
                            {{$data->first_name}} 
                            {{$data->last_name}}
                        </div>
                        
                        <div class="col-sm-2">
                            <b> Profession : </b>
                        </div>
                        <div class="col-sm-4">
                            {{$data->profession}} 
                        </div>
                    </div> 
                    
                    <div class="row mt-3">
                        <div class="col-sm-2">
                            <b> Company Name : </b>
                        </div>
                        <div class="col-sm-4">
                            {{$data->company_name}} 
                        </div>
                        
                        <div class="col-sm-2">
                            <b> Email : </b>
                        </div>
                        <div class="col-sm-4">
                            {{$data->email}} 
                        </div>
                    </div>
                    
                    <div class="row mt-3">
                        <div class="col-sm-2">
                            <b> Contact : </b>
                        </div>
                        <div class="col-sm-4">
                            {{$data->contact}} 
                        </div>
                        
                        <div class="col-sm-2">
                            <b> Whatapp Contact : </b>
                        </div>
                        <div class="col-sm-4">
                            {{$data->whatapp_contact}} 
                        </div>
                    </div>
                    
                    <div class="row mt-3">
                        <div class="col-sm-2">
                            <b> Website Url : </b>
                        </div>
                        <div class="col-sm-4">
                            {{$data->website_url}} 
                        </div>
                        
                        <div class="col-sm-2">
                            <b> Address : </b>
                        </div>
                        <div class="col-sm-4">
                            {{$data->address}} 
                        </div>
                    </div>
                    
                    <div class="row mt-3">
                        <div class="col-sm-2">
                            <b> Coupon Code : </b>
                        </div>
                        <div class="col-sm-4">
                            {{$data->coupon_code}} 
                        </div>
                        
                        <div class="col-sm-2">
                            <b> Coupon Per : </b>
                        </div>
                        <div class="col-sm-4">
                            {{$data->coupon_per}} 
                        </div>
                    </div>
                    
                    <div class="row mt-3">
                        <div class="col-sm-2">
                            <b> Payment Amount : </b>
                        </div>
                        <div class="col-sm-4">
                            {{$data->payment_amount}} 
                        </div>
                        
                        <div class="col-sm-2">
                            <b> Payment Status : </b>
                        </div>
                        <div class="col-sm-4">
                            {{$data->payment_status}} 
                        </div>
                    </div>
                    
                    <div class="row mt-3">
                        <div class="col-sm-2">
                            <b> Total Amount : </b>
                        </div>
                        <div class="col-sm-4">
                            {{$data->total_amount}} 
                        </div>
                        
                        <div class="col-sm-2">
                            <b> Payment Date : </b>
                        </div>
                        <div class="col-sm-4">
                            {{$data->payment_date}} 
                        </div>
                    </div>
                    
                    <div class="row mt-3">
                        <div class="col-sm-2">
                            <b> Transaction Id : </b>
                        </div>
                        <div class="col-sm-4">
                            {{$data->transaction_id}} 
                        </div>
                        
                        <div class="col-sm-2">
                            <b> Payment Id : </b>
                        </div>
                        <div class="col-sm-4">
                            {{$data->payment_id}} 
                        </div>
                    </div>
                    
                    <div class="row mt-3">
                        <div class="col-sm-2">
                            <b> Image : </b>
                        </div>
                        <div class="col-sm-4">
                             <img src="{{asset('upload/userinformation/'.$data->image)}}" width="30%">
                        </div>
                        
                        <div class="col-sm-2">
                            <b> Company Logo : </b>
                        </div>
                        <div class="col-sm-4">
                            <img src="{{asset('upload/userinformation/'.$data->logo)}}" width="30%">
                        </div>
                    </div>
                    
                    <div class="row mt-3">
                        <div class="col-sm-2">
                            <b> Theme Image : </b>
                        </div>
                        <div class="col-sm-10">
                             <img src="{{asset('upload/theme/'.$data->image)}}" width="120px" >
                        </div>
                    </div>
                    
                    <div class="row mt-3">
                        <div class="col-sm-2">
                            <b> Description : </b>
                        </div>
                        <div class="col-sm-10">
                             <?php echo $data->description; ?>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</main>
@stop