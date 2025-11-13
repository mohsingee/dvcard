@extends('front.layout.default_layout')
@section('content')

<main class="app-content">
    <div class="app-title">
        <div>
            <h1><i class="fa fa-dashboard"></i> Welcome in DIGI vCard</h1>
        </div>
        <ul class="app-breadcrumb breadcrumb">

            @if($status == "TXN_SUCCESS")
               
            @else
            <li><b> Payment Not Done </b></li>
            
            @endif
        </ul>
    </div>
    <!---->
    <div class="row bg-white">
        <input type="hidden" value="http://digivisitingcards.com/visitingCard/{{Auth::user()->visitor_id}}" id="myInput">
        <div class="col-sm-12 p-0">
            <iframe width="100%" height="600px" src="https://digivisitingcards.com/preViewCard/{{Auth::user()->visitor_id}}" frameborder="0" allow="autoplay; encrypted-media" allowfullscreen></iframe>
        </div>
    </div>

</main>
@stop

<!--<input type="submit" role="menuitem" value="Finish"><a href="#finish" role="menuitem">Finish</a>-->
