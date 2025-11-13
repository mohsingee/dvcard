@extends('front.layout.default_layout')
@section('content')
<main class="app-content">
    <div class="app-title">
        <div>
            <h1><i class="fa fa-rss"></i> Add Payment Links</h1>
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
        <div class="col-md-5 bg-white py-3 border">

            <form action="{{url('paymentLinkSave')}}" id="" method="post" enctype="multipart/form-data">
                @csrf
                <div class="form-group">
                    <label class="control-label">Payment Title<span class="text-danger">*</span></label>
                    <select class="form-control " name="payment_id" required>

                        <option value=""> -- Select Field -- </option>
                        @foreach($payment_data as $link)
                        <option value="{{$link->payment_id}}"> {{$link->link_name}}</option>
                        @endforeach

                    </select>
                </div>
                <div class="form-group">
                    <label class="control-label">Payment Link<span class="text-danger">*</span></label>
                    <input type="url" class="form-control" name="url" placeholder="Url With http://">
                </div>
                <div class="form-group">
                    <label class="control-label">Bank Name<span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="bank_name" placeholder="Bank Name">
                </div>
                <div class="form-group">
                    <label class="control-label">Customer Name<span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="customer_name" placeholder="Customer Name">
                </div>
                <div class="form-group">
                    <label class="control-label">IFSC Code<span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="ifsc_code" placeholder="IFSC Code">
                </div>
                <div class="form-group">
                    <label class="control-label">Account Number<span class="text-danger">*</span></label>
                    <input type="text" class="form-control" name="account_number" placeholder=Account Number">
                </div>

                <button class="btn btn-primary" type="submit"><i class="fa fa-fw fa-lg fa-check-circle"></i>Save</button>
            </form>
        </div>
    </div>
</main>
@stop
