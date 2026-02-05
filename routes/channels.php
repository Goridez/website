<?php

use Illuminate\Support\Facades\Broadcast;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;

Broadcast::channel('admin-channel', function ($user) { 
    return $user && Sentinel::inRole('admin', $user);
});