@extends('front.layout.default_layout')
@section('content')
<main class="app-content">
    <div class="app-title">
        <div>
            <h1><i class="fa fa-rss"></i> Payment Links</h1>
        </div>
        <ul class="app-breadcrumb breadcrumb">
            <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
            <li class="breadcrumb-item"><a href="#">Payment Links Setting</a></li>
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
        <div class="col-sm-8 bg-white py-3 border">
            <div class="form-group formGroupShadow">
                <a class="form-control d-flex justify-content-center" href="{{url('addPaymentLink')}}" style="background-color:#009688; color:white;"> + Add Payment Link </a>
            </div>
            <div class="table-rep-plugin">
                <div class="table-responsive" data-pattern="priority-columns">
                    <table class="table  table-striped table-bordered" cellspacing="0" style="width:100%;">
                        <thead>
                            <tr>
                                <th>S.No</th>
                                <th>Title</th>
                                <th>Url</th>
                                <th>Bank Name</th>
                                <th>Customer Name</th>
                                <th>IFSC Code</th>
                                <th>Account Number</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php $i = 1 @endphp
                            @foreach($paymentLink_data as $data)
                            <tr>
                                <td>{{$i}}.</td>
                                <td>{{$data->link_name}}</td>
                                <td>{{$data->url}}</td>
                                <td>{{$data->bank_name}}</td>
                                <td>{{$data->customer_name}}</td>
                                <td>{{$data->ifsc_code}}</td>
                                <td>{{$data->account_number}}</td>
                                <td class="text-center">

                                    <a href="{{url('paymentLinkUpdate',$data->paymentlink_id)}}"><span class="basic_table_icon" style="font-size: 20px;color: green;"><i class="fa fa-pencil" aria-hidden="true"></i></span></a>

                                    <a href="{{url('paymentLinkDelete',$data->paymentlink_id)}}" onClick="return confirm('Are you sure?');"><span class="basic_table_icon" style="font-size: 20px;color: red;margin-left: 20px;"><i class="fa fa-trash-o" aria-hidden="true"></i></span></a>
                                </td>
                            </tr>
                            @php $i++ @endphp
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</main>
@stop
