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
    <form action="{{url('userInformationSave')}}" method="post" enctype="multipart/form-data">
        @csrf
        <div class="row">
            <div class="col-sm-5 bg-white py-3 border">
                <div class="form-group">
                    <label class="control-label">First Name <span class="text-danger">*</span></label>
                    <input class="form-control" type="text" name="first_name" autofocus required placeholder="First Name">
                </div>
                <div class="form-group">
                    <label class="control-label">Last Name <span class="text-danger">*</span></label>
                    <input class="form-control" type="text" name="last_name" required placeholder="Last Name">
                </div>
                <div class="form-group">
                    <label class="control-label">Profession <span class="text-danger">*</span></label>
                    <input class="form-control" type="text" name="profession" required placeholder="Profession">
                </div>
                <div class="form-group">
                    <label class="control-label">Company <span class="text-danger">*</span></label>
                    <input class="form-control" type="text" name="company_name" required placeholder="Company">
                </div>
                <div class="form-group">
                    <label class="control-label">Email <span class="text-danger">*</span></label>
                    <input class="form-control" type="email" name="email" required placeholder="Email">
                </div>
                <div class="form-group">
                    <label class="control-label">Contact <span class="text-danger">*</span></label>
                    <input class="form-control" type="number" name="contact" required placeholder="910000000000">
                </div>
                <div class="form-group">
                    <label class="control-label">Whatapp Contact <span class="text-danger">*</span></label>
                    <input class="form-control" type="number" name="whatapp_contact" required placeholder="910000000000">
                </div>
                <div class="form-group">
                    <label class="control-label">Website Url (use: https:// e.g. http://www.abc.com)<span class="text-danger"></span></label>
                    <input class="form-control" type="url" name="website_url" placeholder="Website(use: https:// e.g. http://www.abc.com)">
                </div>
                <div class="form-group">
                    <label class="control-label">Address <span class="text-danger">*</span></label>
                    <textarea class="form-control" type="number" name="address" required placeholder="Address"></textarea>
                </div>
                <button class="btn btn-primary" type="submit"><i class="fa fa-fw fa-lg fa-check-circle"></i>Save & Next</button>
            </div>

        </div>
    </form>
</main>
<!---->
@stop
