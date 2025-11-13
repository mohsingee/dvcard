@extends('masters.layout.default_layout')
@section('content')
    
    <main class="app-content">
        <div class="app-title">
            <div>
                <h1><i class="fa fa-info"></i>  Add Faq </h1>
            </div>
            <ul class="app-breadcrumb breadcrumb">
                <a class="btn btn-primary icon-btn" href="{{route('faq')}}"><i class="fa fa-eye"></i> Faq List</a>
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
                <div class="card-box">
                    <form action="{{route('faqSave')}}" method="post" enctype="multipart/form-data">
                      @csrf
                      
                        <div class="row col-sm-12">
                            
                            <div class="col-sm-12">
                                <div class="form-group">
                                    <label class="control-label"> Heading</label>
                                    <input class="form-control" type="text" name="heading" placeholder="Heading" required>
                                </div>
                            </div>

                            <div class="col-sm-12">
                            <div class="form-group">
                                <label class="control-label"> Description </label>
                                <textarea class="form-control" type="text" name="description" placeholder="Packge Comment" id="summary-ckeditor"></textarea>
                            </div>
                        </div>

                            <div class="col-sm-12">
                                <button class="btn btn-primary" type="submit"><i class="fa fa-fw fa-lg fa-check-circle"></i>Save</button>&nbsp;
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>

@stop