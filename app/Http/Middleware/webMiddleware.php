<?php

namespace App\Http\Middleware;

use Closure;
use View;
use DB;
use App\Otherpage;
use App\Category;
use Auth;
use config;
class webMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if(isset(Auth::user()->id))
        {   
            $userImage = DB::table('user_information')->where('user_id',Auth::user()->id)->value('image');
            if($userImage != "")
            {
                $userImage = $userImage;
            }
            else
            {
                $userImage = "hup";
            }
        }
        else
        {
            $userImage = "hup";
        }
        View::share('userImage', $userImage);


        /* Site Inforamtion Code Start */
        $site_info = DB::table('site_profile')->where('site_profile_id', 1)->get();
        View::share('site_info', $site_info);



        return $next($request);
    }
}
