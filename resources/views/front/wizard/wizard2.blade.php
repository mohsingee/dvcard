@extends('front.layout.default_layout')
@section('content')
<main class="app-content">
    <div class="app-title">
        <div>
            <h1><i class="fa fa-user"></i> About Profile</h1>
        </div>
        <ul class="app-breadcrumb breadcrumb">
            <li class="breadcrumb-item"><i class="fa fa-home fa-lg"></i></li>
            <li class="breadcrumb-item"><a href="#">Profile Setting</a></li>
        </ul>
    </div>
    <form action="{{url('userInformationProfileSave')}}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="row">
            <div class="col-sm-5 bg-white py-3 border">
                <div class="form-group">
                    <label class="control-label">Choose Profile Image <span class="text-danger">(Should be 300 * 350 Pixel) *</span></label>
                    <input class="form-control" type="file" name="image" required>
                </div>
                <div class="form-group">
                    <label class="control-label">Choose Company Image <span class="text-danger">*</span></label>
                    <input class="form-control" type="file" name="logo" required>
                </div>

                <button class="btn btn-primary" type="submit"><i class="fa fa-fw fa-lg fa-check-circle"></i>Save & Next</button>
            </div>

        </div>
    </form>
</main>
<!---->
@stop
