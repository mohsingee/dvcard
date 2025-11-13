@extends('masters.layout.default_layout')
@section('content')
    <main class="app-content">
        <div class="app-title">
            <div>
                <h1><i class="fa fa-map-marker"></i>  Edit Site Profile </h1>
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

                    @foreach($address_datas as $data)
                    <form action="{{route('addressEdit_save')}}" method="post" enctype="multipart/form-data">
                      @csrf
                        <div class="row col-sm-12">

                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label class="control-label"> Email<span class="text-danger"> <b> * </b></span></label>
                                    <input class="form-control" type="email" name="email" value="{{$data->email}}">
                                </div>
                            </div>
                            
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label class="control-label"> Contat<span class="text-danger"> <b> * </b></span></label>
                                    <input class="form-control" type="number" name="contact" value="{{$data->contact}}">
                                </div>
                            </div> 

                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label class="control-label"> Facebook Link<span class="text-danger"> <b> * </b></span></label>
                                    <input class="form-control" type="text" name="fb_link" value="{{$data->fb_link}}">
                                </div>
                            </div> 

                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label class="control-label"> Skype Link<span class="text-danger"> <b> * </b></span></label>
                                    <input class="form-control" type="text" name="skype"  value="{{$data->skype}}">
                                </div>
                            </div> 

                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label class="control-label"> Linkedin Link <span class="text-danger"> <b> * </b></span></label>
                                    <input class="form-control" type="text" name="linkedin_link" value="{{$data->linkedin_link}}">
                                </div>
                            </div> 
                            
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label class="control-label"> Instagram  <span class="text-danger"> <b> * </b></span></label>
                                    <input class="form-control" type="text" name="instagram" value="{{$data->instagram}}">
                                </div>
                            </div> 
                            
                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label class="control-label"> Youtube  <span class="text-danger"> <b> * </b></span></label>
                                    <input class="form-control" type="text" name="youtube" value="{{$data->youtube}}">
                                </div>
                            </div> 

                            <div class="col-sm-6">
                                <div class="form-group">
                                    <label class="control-label"> Whatapp  <span class="text-danger"> <b> * </b></span></label>
                                    <input class="form-control" type="text" name="whatapp" value="{{$data->whatapp}}">
                                </div>
                            </div> 
                            
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label class="control-label"> Address<span class="text-danger"> <b> * </b> </span></label>
                                    <textarea class="form-control"  name="address"  required placeholder="Description"><?php echo $data->address; ?></textarea>
                                </div>
                            </div>


                             
                            
                            


                            <div class="col-sm-12">
                                <button class="btn btn-primary" type="submit"><i class="fa fa-fw fa-lg fa-check-circle"></i>Save</button>&nbsp;
                            </div>
                        </div>
                    </form>

                    @endforeach
                </div>
            </div>
        </div>
    </main>
    <!-- Essential javascripts for application to work-->



@stop
