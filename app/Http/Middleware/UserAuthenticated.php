<?php

namespace App\Http\Middleware;

use Closure;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response; 
 

class UserAuthenticated
{
   
    public function handle($request, Closure $next)
    {   
        if( Sentinel::check() ) {
            if( Sentinel::getUser()->roles()->first()->slug == 'user' ) {
                return $next($request);      
            }
        } 
        return redirect()->route('login'); 
       
    }
    }