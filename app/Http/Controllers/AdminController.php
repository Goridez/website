<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function createAdmin()
    {
        return view('admin.createadmin');
    }


    public function getAdmins()
    {
        $users = DB::table('users')
            ->select([
                'users.id',
                'users.image',
                'users.first_name',
                'users.last_name',
                DB::raw("CONCAT('+',users.phone_code, ' ', users.phone) as phone"),
                'users.email',
                'users.status',
                'users.created_at'
            ])
            ->join('role_users', 'users.id', '=', 'role_users.user_id') 
            ->join('roles', 'role_users.role_id', '=', 'roles.id') 
           ->where('roles.slug', 'admin');

        return DataTables::of($users)
            ->addColumn('checkbox', function($user) {
                return  
                '<div class="flex items-center h-5">
                        <input value="'.$user->id.'" id="userstable-checkbox-'.$user->id.'" type="checkbox" class="border-gray-200 rounded text-blue-600 focus:ring-blue-500 dark:bg-neutral-800 dark:border-neutral-700 dark:checked:bg-blue-500 dark:checked:border-blue-500 dark:focus:ring-offset-gray-800">
                        <label for="userstable-checkbox-'.$user->id.'" class="sr-only">Checkbox</label>
                </div>';
            })
            ->addColumn('name', function ($user) { 
                $imageUrl = Str::startsWith($user->image, ['http://', 'https://'])
                    ? $user->image
                    : Storage::url($user->image);
            
                return '<div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <img class="inline h-8 w-8 object-cover rounded-full mr-2" src="' . $imageUrl . '">
                                ' . $user->first_name . ' ' . $user->last_name . '
                            </div>
                        </div>';
            })
            ->addColumn('status_badge', function($user) {
                $color = $user->status === 'active' ? 'bg-emerald-50 text-emerald-600 dark:bg-white/10 dark:text-white' : 'bg-red-50 text-red-600 dark:bg-white/10 dark:text-white';
                return '<span class="inline-flex items-center gap-x-1.5 py-1.5 px-3 rounded-full text-[10px] font-medium '.$color.'"> <i class="fa-duotone fa-circle-check fa-lg"></i> '.ucfirst($user->status).'</span>';
            })
           
            ->editColumn('email', function($user) {
                return  
                    $user->email.
                    '<button class="opacity-0 group-hover:opacity-100 transition-opacity absolute right-2 top-1/2 -translate-y-1/2 px-2 py-1 bg-white border-gray-100 dark:bg-neutral-700 border rounded-md text-xs flex items-center font-VietanamPro shadow-md" aria-haspopup="dialog" aria-expanded="false" aria-controls="hs-offcanvas-right" data-hs-overlay="#hs-offcanvas-right">'.
                        '<svg xmlns="http://www.w3.org/2000/svg" class="size-4 mr-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M15 3v18"/><path d="m8 9 3 3-3 3"/></svg> Open'.
                    '</button>';
            })
            ->rawColumns(['checkbox', 'name','email', 'status_badge', 'action'])
            ->make(true);
    }



    public function storeAdmin(Request $request) {
        
        $customMessages = [
            'email.unique' => 'Email address already registered',
            'phone.unique' => 'Phone number already registered',
            'password.min' => 'Password must be at least 6 characters',
            'aadhaar_card.required' => 'Aadhaar Card is required',
            'pan_card.required' => 'PAN Card is required',
            'license.required' => 'License is required',
            '*.image' => 'The file must be an image',
            '*.mimes' => 'Only JPEG, PNG, JPG, and GIF images are allowed'
        ];
    
        $validator = Validator::make($request->all(), [
            'firstname' => 'required|string|max:50',
            'lastname' => 'required|string|max:50',
            'email' => 'required|email|unique:users',
            'phonecode' => 'required|string|max:5',
            'phone' => ['required', 'unique:users'],
            'password' => ['required']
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
            if ($request->hasFile('adminimage')) {
                $imagePath = $request->file('adminimage')->store('profile_images', 'public'); 
            } else {
                $seed = random_int(10000, 9999999); 
                $imagePath = "https://api.dicebear.com/9.x/dylan/svg?seed=".$seed."&backgroundColor=619eff,ffa6e6&facialHairProbability=0";
            }
    
             
            $user = Sentinel::registerAndActivate([
                'image' => $imagePath,
                'email' => $request->email,
                'phone_code' => $request->phonecode,
                'phone' => $request->phone,
                'password' => $request->password,
                'first_name' => $request->firstname,
                'last_name' => $request->lastname, 
            ]);
            $role = Sentinel::findRoleBySlug('admin');
            if ($role) {
                $role->users()->attach($user);
            } 
               
            DB::table('users')
                 ->where('id', $user->id)
                 ->update([
                 'email_verified' => 'yes',
                 'phone_verified' => 'yes',
                 ]);
     
            
            DB::commit();
    
            return response()->json([
                'success' => true,
                'message' => 'Registration Successful!'
            ]);
        } catch (\Exception $e) {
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





     public function showProfilePage() {
         
        return view('admin.profile');
    }

    public function uploadImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,webp'
        ]);

        $user = Sentinel::check(); 
        if ($request->hasFile('image')) { 
            if ($user->image && !Str::startsWith($user->image, ['http://', 'https://'])) {
                Storage::delete($user->image);
            }

            $path = $request->file('image')->store('profile_images', 'public');
            DB::table('users')
            ->where('id', $user->id)
            ->update([
                'image' => $path
            ]);
            return response()->json([
                'image_url' => Storage::url($path)
            ]);
        }

        return response()->json(['error' => 'Image upload failed']);
    }


    public function update(Request $request)
    {
        $validated = $request->validate([
            'firstname' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
             'email' => 'required|email', 
             'phone' => 'required',
        ]);

        $user = Sentinel::check(); 
        DB::table('users')
        ->where('id', $user->id)
       ->update([
            'first_name' => $validated['firstname'],
            'last_name' => $validated['lastname'],
            'email' => $validated['email'],
            'phone' => $validated['phone']
       ]);

        return response()->json(['message' => 'Profile Updated Successfully']);
    }


}
