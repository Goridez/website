<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;
use Carbon\Carbon;

class CouponController extends Controller
{
    public function show()
    {
        $users = DB::table('users')
         ->select('users.*')
         ->join('role_users', 'users.id', '=', 'role_users.user_id') 
         ->join('roles', 'role_users.role_id', '=', 'roles.id') 
         ->where('roles.slug', '=', 'user')
         ->get();
        return view('admin.coupons', compact('users'));
    }
    public function store(Request $request)
    {
         
    $validated = $request->validate([
        'user' => 'nullable|exists:users,id',
        'code' => 'required|string|max:255|unique:coupons,name',
        'discount' => 'required|numeric|min:0|max:100',
        'description' => 'required|string|max:1000',
        'expiry' => 'required|date|after_or_equal:today',
    ]);

    try {
        DB::beginTransaction(); 
        $userId = !empty($validated['user']) ? $validated['user'] : NULL;
        $type = !empty($validated['user']) ? 'specific' : 'all'; 

        DB::table('coupons')->insert([
            'type'     => $type,
            'users_id'     => $userId,
            'name'        => $validated['code'],
            'discount_percentage'    => $validated['discount'],
            'description' => $validated['description'],
            'expire' => $validated['expiry']
        ]);

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Coupon created successfully.'
        ]);

    } catch (\Exception $e) {
        DB::rollBack(); 

        return response()->json([
            'status' => false,
            'message' => 'Failed to create coupon.',
            'error' => $e->getMessage()  
        ]);
    }
    }



 

public function fetchAllCoupons()
{
    $coupons = DB::table('coupons')
        ->select([ 
            'id',
            'name',
            'discount_percentage',
            'description',
            'expire'
        ])
        ->where('type','all')
        ->orderBy('id','desc');
        

    return DataTables::of($coupons)
   
        ->addColumn('status_badge', function ($coupon) {
            $now = now();
            $isActive = $coupon->expire > $now;

            $statusText = $isActive ? 'Active' : 'Expired';
            $color = $isActive
                ? 'bg-emerald-50 text-emerald-600 dark:bg-white/10 dark:text-white'
                : 'bg-red-50 text-red-600 dark:bg-white/10 dark:text-white';

            return '<span class="inline-flex items-center gap-x-1.5 py-1.5 px-3 rounded-full text-[10px] font-medium ' . $color . '">
                        <i class="fa-duotone fa-circle-check fa-lg"></i> ' . $statusText . '
                    </span>';
        })
        ->addColumn('action', function ($coupon) {
            return '<div class="flex flex-col sm:inline-flex sm:flex-row rounded-lg gap-1">
                        <button type="button" id="'.$coupon->id.'" class="delete-coupon-btn cursor-pointer p-2 inline-flex items-center gap-x-2 bg-[#fd397a] text-white rounded-lg">
                            <i class="fa-regular fa-trash-can"></i>
                        </button> 
                    </div>';
        })
          ->editColumn('discount_percentage', function ($coupon) {
            return $coupon->discount_percentage . '%';
        })
        ->editColumn('expire', function ($coupon) { 
            return Carbon::parse($coupon->expire)->format('d M Y, h:i A');  
        })
        ->rawColumns(['status_badge', 'action'])
        ->make(true);
}





public function fetchSpecificCoupons()
{
    $coupons = DB::table('coupons')
        ->select([
            'coupons.id',
            'coupons.name',
            'coupons.discount_percentage',
            'coupons.expire',
            'users.image',
            'users.first_name',
            'users.last_name',
            'users.email'
        ])
        ->join('users', 'coupons.users_id', '=', 'users.id') 
        ->where('coupons.type', 'specific')
        ->orderBy('coupons.id','desc');

    return DataTables::of($coupons)
        ->addColumn('username', function($coupon) {
            $imageUrl = Str::startsWith($coupon->image, ['http://', 'https://'])
                ? $coupon->image
                : Storage::url($coupon->image);
            
            return '<div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <img class="inline h-8 w-8 object-cover rounded-full mr-2" src="' . $imageUrl . '">
                            ' . $coupon->first_name . ' ' . $coupon->last_name . '
                        </div>
                    </div>';
        })
        ->addColumn('status_badge', function ($coupon) {
            $now = now();
            $isActive = Carbon::parse($coupon->expire)->gt($now);

            $statusText = $isActive ? 'Active' : 'Expired';
            $color = $isActive
                ? 'bg-emerald-50 text-emerald-600 dark:bg-white/10 dark:text-white'
                : 'bg-red-50 text-red-600 dark:bg-white/10 dark:text-white';

            return '<span class="inline-flex items-center gap-x-1.5 py-1.5 px-3 rounded-full text-[10px] font-medium ' . $color . '">
                        <i class="fa-duotone fa-circle-check fa-lg"></i> ' . $statusText . '
                    </span>';
        })
        ->addColumn('expiry_status', function ($coupon) {
            $expireDate = Carbon::parse($coupon->expire);
            $now = now();
            
            if ($now->gt($expireDate)) {
                return '<span class="text-red-500">Expired</span>';
            }
            
     
        })
        ->addColumn('action', function ($coupon) {
            return '<div class="flex flex-col sm:inline-flex sm:flex-row rounded-lg gap-1">
                        <button id="'.$coupon->id.'" type="button" class="delete-coupon-btn cursor-pointer p-2 inline-flex items-center gap-x-2 bg-[#fd397a] text-white rounded-lg">
                            <i class="fa-regular fa-trash-can"></i>
                        </button> 
                    </div>';
        })
        ->editColumn('discount_percentage', function ($coupon) {
            return $coupon->discount_percentage . '%';
        })
        ->editColumn('expire', function ($coupon) { 
            return Carbon::parse($coupon->expire)->format('d M Y, h:i A');  
        })
        ->rawColumns(['username', 'status_badge', 'action', 'expiry_status'])
        ->make(true);
}


public function deleteCoupon($id) {
try {
        DB::beginTransaction();
 
        $deleted = DB::table('coupons')
            ->where('id', $id)
            ->delete();

        if ($deleted) {
            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Coupon Deleted Successfully'
            ]);
        }

        DB::rollBack();
        return response()->json([
            'success' => false,
            'message' => 'Failed To Delete Coupon'
        ], 500);

    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
            'success' => false,
            'message' => 'An error occurred while deleting coupon',
            'error' => $e->getMessage()
        ], 500);
    }
}



 
}
