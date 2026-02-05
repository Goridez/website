<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;

class UserCouponController extends Controller
{
    public function showCouponPage() {
        $user = Sentinel::check();
        $coupons =DB::table('coupons')
        ->where('users_id',$user->id)
        ->where('status', 'unused')
        ->get();
         
        return view('user.coupons', compact('coupons'));
    }


    public function updateCoupon(Request $request)
    {
        DB::table('coupons') 
        ->where('id', $request->id) 
        ->update(['revealed' => 'yes']);
        return response()->json([
            'success' => true 
        ]);
    }
}
