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

class VendorController extends Controller
{
    public function createVendor()
    {
        return view('admin.createvendor');
    }


    public function getVendors()
    {
        $vendors = DB::table('vendor')
            ->select([
                'id',
                'image',
                'name',
                'email',
                DB::raw("CONCAT('+', phonecode, ' ', phone) as phone"),
                'address',
                'status',
                'created'
            ]);
    
        return DataTables::of($vendors)
            ->editColumn('name', function ($vendor) { 
                $imageUrl = Str::startsWith($vendor->image, ['http://', 'https://'])
                    ? $vendor->image
                    : asset(Storage::url($vendor->image));
            
                return '<div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <img class="inline h-8 w-8 object-cover rounded-full mr-2" src="' . $imageUrl . '">
                                ' . e($vendor->name) . ' 
                            </div>
                        </div>';
            })
            ->addColumn('status_badge', function($vendor) {
                $color = $vendor->status === 'active' 
                    ? 'bg-emerald-50 text-emerald-600 dark:bg-white/10 dark:text-white' 
                    : 'bg-red-50 text-red-600 dark:bg-white/10 dark:text-white';
                return '<span class="inline-flex items-center gap-x-1.5 py-1.5 px-3 rounded-full text-[10px] font-medium '.$color.'"> 
                          <i class="fa-duotone fa-circle-check fa-lg"></i> '.ucfirst($vendor->status).'
                        </span>';
            })
            ->addColumn('action', function($vendor) {
                return '<div class="flex flex-col sm:inline-flex sm:flex-row rounded-lg gap-1">
                <button type="button" id="'.$vendor->id.'" 
                              class="edit-vendor-btn cursor-pointer p-2 inline-flex items-center gap-x-2 bg-blue-500 text-white rounded-lg">
                            <i class="fa-regular fa-pen-to-square"></i>
                          </button> 

                          <button type="button" id="'.$vendor->id.'" 
                              class="delete-vendor-btn cursor-pointer p-2 inline-flex items-center gap-x-2 bg-rose-500 text-white rounded-lg">
                            <i class="fa-regular fa-trash-can"></i>
                          </button> 
                        </div>';
            })
            ->editColumn('created', fn($vendor) => now()->parse($vendor->created)->format('Y-m-d H:i'))
            ->rawColumns(['name', 'status_badge', 'action'])
            ->make(true);
    }






    public function storeVendor(Request $request){
        $customMessages = [
            'email.unique' => 'Email address already registered',
            'phone.unique' => 'Phone number already registered',   
            '*.image' => 'The file must be an image',
            '*.mimes' => 'Only JPEG, PNG, JPG, and GIF images are allowed'
        ];
    
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:50', 
            'email' => 'required|email|unique:vendor',
            'phonecode' => 'required|string|max:5',
            'phone' => ['required', 'unique:vendor'],
            'address' => 'required|string|max:200', 
            'city' => 'required|string|max:50', 
            'pincode' => 'required|numeric', 
        ], $customMessages);


        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ]);
        }
        try {
            DB::beginTransaction(); 

            $imagePath = NULL;
            if ($request->hasFile('vendorimage')) {
                $imagePath = $request->file('vendorimage')->store('profile_images', 'public'); 
            } else {
                $seed = random_int(10000, 9999999); 
                $imagePath = "https://api.dicebear.com/9.x/dylan/svg?seed=".$seed."&backgroundColor=619eff,ffa6e6&facialHairProbability=0";
            }

            DB::table('vendor')->insert([
                'image' => $imagePath, 
                'name' => $request->name,
                'email' => $request->email,
                'phonecode' => $request->phonecode,
                'phone' => $request->phone,
                'address' => $request->address,
                'city' => $request->city,
                'pincode' => $request->pincode,
            ]);

            DB::commit();
    
            return response()->json([
                'success' => true,
                'message' => 'Vendor Created!'
            ]);



        }catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Registration Error: ' . $e->getMessage()); 
    
            $errorMessage =  $e->getMessage();
            if (strpos($e->getMessage(), 'users_email_unique') !== false) {
                $errorMessage = 'Email address already registered';
            } elseif (strpos($e->getMessage(), 'users_phone_unique') !== false) {
                $errorMessage = 'Phone number already registered';
            } 
            return response()->json([
                'success' => false,
                'message' => $errorMessage
            ]);
        } 

    }

 
public function fetchSingleVendor(Request $request)
{
    $request->validate([
        'id' => 'required|integer|exists:vendor,id'
    ]);

    try {
      
        $vendor = DB::table('vendor')  
            ->where('vendor.id', $request->id)
            ->first();

        if (!$vendor) {
            return response()->json([
                'success' => false,
                'message' => 'Vendor not found'
            ], 404);
        }
 
        $response = [
            'id' => $vendor->id,
            'name' => $vendor->name,
            'email' => $vendor->email, 
            'phonecode' => $vendor->phonecode, 
            'phone' => $vendor->phone,
            'address' => $vendor->address,
            'city' => $vendor->city,
            'pincode' => $vendor->pincode
        ];

        return response()->json([
            'success' => true,
            'vendor' => $response
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Failed to fetch vendor',
            'error' => $e->getMessage()
        ], 500);
    }
}


public function edit(Request $request)
{
    $validated = $request->validate([
        'id' => 'required|integer|exists:vendor,id',
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:vendor,email,'.$request->id,
        'phonecode' => 'required|string|max:10',
        'phone' => 'required|string|max:20',
        'address' => 'required|string',
        'city' => 'required|string|max:100',
        'pincode' => 'required|string|max:20'
    ]);

    try {
        DB::beginTransaction();

        $updated = DB::table('vendor')
            ->where('id', $validated['id'])
            ->update([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phonecode' => $validated['phonecode'],
                'phone' => $validated['phone'],
                'address' => $validated['address'],
                'city' => $validated['city'],
                'pincode' => $validated['pincode']
            ]);
           DB::commit();
       
            return response()->json([
                'success' => true,
                'message' => 'Vendor updated successfully'
            ]);
         

         
    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
            'success' => false,
            'message' => 'An error occurred while updating vendor',
            'error' => $e->getMessage()
        ], 500);
    }
}

public function delete($id)
{ 
    try {
        DB::beginTransaction();
 
        $deleted = DB::table('vendor')
            ->where('id', $id)
            ->delete();

        if ($deleted) {
            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Vendor deleted successfully'
            ]);
        }

        DB::rollBack();
        return response()->json([
            'success' => false,
            'message' => 'Failed to delete vendor'
        ], 500);

    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
            'success' => false,
            'message' => 'An error occurred while deleting vendor',
            'error' => $e->getMessage()
        ], 500);
    }
}







}
