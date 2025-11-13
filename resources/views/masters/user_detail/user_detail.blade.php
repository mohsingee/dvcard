@extends('masters.layout.default_layout')
@section('content')
<main class="app-content">
    <div class="app-title">
        <div>
            <h1><i class="fa fa-user"></i> &nbsp; User Details</h1>
        </div>
        <ul class="app-breadcrumb breadcrumb">
            <a class="btn btn-primary icon-btn" href="{{route('export')}}"><i class="fa fa-download"></i> Export User Data</a>
        </ul>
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
            
            <!--<form method="POST" enctype="multipart/form-data">
                @csrf
                <a class="btn btn-warning" href="{{route('export')}}">Export User Data</a>
            </form>-->
            
            
            <div class="card-box">
                <div class="table-rep-plugin">
                    <div class="table-responsive" data-pattern="priority-columns">
                        <table id="example" class="table  table-striped table-bordered" cellspacing="0" style="width:100%;">
                            <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th> Name </th>
                                    <th> Email</th>
                                    <th> Amount </th>
                                    <th> Coupon Discount </th>
                                    <th> Coupon Code </th>
                                    <th> Payment Status </th>
                                    <th> Date </th>
                                     <th>Card Active </th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $i = 1 @endphp
                                @foreach($user_data as $data)
                                <tr>
                                    <td>{{$i}}.</td>
                                    <td><a href="{{route('userInformationDetailShow',$data->user_id)}}">{{$data->first_name}} {{$data->last_name}}</a></td>
                                    <td>{{$data->email}}</td>
                                    <td>
                                        @if($data->payment_amount == 0)
                                        <?php echo "No Record Found"; ?>
                                        @else
                                        {{$data->payment_amount}}

                                        @endif


                                    </td>
                                    <td>
                                        @if($data->coupon_per == 0)
                                        <?php echo "No Record Found"; ?>
                                        @else
                                        {{$data->coupon_per}}

                                        @endif


                                    </td>
                                    <td>

                                        @if($data->coupon_code == "")
                                        <?php echo "No Record Found"; ?>
                                        @else
                                        {{$data->coupon_code}}

                                        @endif

                                    </td>
                                    <td>
                                     {{$data->payment_status}}
                                    </td>
                                    <td>
                                        @if($data->payment_date == "")
                                        <?php echo "No Record Found"; ?>
                                        @else
                                        {{$data->payment_date}}

                                        @endif

                                    </td>
                                    
                                    <td class="text-center">
                                        <b>{{$data->is_active}}</b> <br>
                                        <form class="mt-4" action="{{route('registerUserUpdate')}}" method="post">
                                            @csrf
                                            <input type="hidden" name="user_id" value="{{$data->user_id}}">
                                            <select class="form-control" required name="is_active">
                                                <option value="">--Select--</option>
                                                <option value="ACTIVE">Active</option>
                                                <option value="INACTIVE">Inactive</option>
                                            </select>
                                            <input type="submit" value="Update" class="form-control mt-2 btn-info">
                                        </form>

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
    </div>
</main>
@stop
