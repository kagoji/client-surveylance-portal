<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Session;
use Redirect;

class UrlCheckMiddleware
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
        if(Session::get('url') ){
            $url_all =  Session::get('_previous');
            $url = $url_all['url'];
//            echo $url;exit;
                return redirect($url);
        }
        return $next($request);
    }
}
