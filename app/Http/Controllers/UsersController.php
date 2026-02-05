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
use Illuminate\Support\Facades\Mail;
// use Yaza\LaravelGoogleDriveStorage\Gdrive;

class UsersController extends Controller
{

    public function createUser()
    {
        return view('admin.createuser');
    }


    public function getUsers(Request $request)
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
                'users.created_at',
                'user_doc.status as doc_status',
                'user_doc.created as uploaded_time'
            ])
            ->join('role_users', 'users.id', '=', 'role_users.user_id') 
            ->join('roles', 'role_users.role_id', '=', 'roles.id') 
            ->leftJoin('user_doc', 'user_doc.users_id', '=', 'users.id') 
            ->where('roles.slug', 'user');
 
        if ($request->has('doc_status') && $request->doc_status !== 'all') {
            if ($request->doc_status === 'none') {
                $users->whereNull('user_doc.status');
            } else {
                $users->where('user_doc.status', $request->doc_status);
            }
        }

        $users->orderBy('users.id', 'desc');

        return DataTables::of($users)
            
            ->addColumn('name', function($user) {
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
            ->addColumn('documents', function($user) {
                if($user->doc_status == 'pending') {
                   $icon = '<i class="fa-solid fa-clock-three text-amber-500"></i>';
                } elseif($user->doc_status == 'verified') {
                    $icon = '<i class="fa-solid fa-circle-check text-green-500"></i>';
                } elseif($user->doc_status == 'denied') {
                    $icon = '<i class="fa-solid fa-arrows-rotate text-rose-500"></i>';
                } else {
                    $icon = '<i class="fa-solid fa-circle-exclamation text-gray-400"></i>';
                }
                return '<div>
                        <span id="'.$user->id.'" class="viewUserDocs inline-flex items-center gap-x-1.5 py-1.5 px-3 rounded-full text-xs font-normal border text-gray-500 border-gray-200 dark:border-neutral-200 cursor-pointer dark:text-white"><i class="fa-regular fa-folder-open"></i> View '.$icon.'</span>
                       </div>';
            })
            ->addColumn('uploaded_time', function($user) {
    return $user->uploaded_time ? date('M d, Y h:i A', strtotime($user->uploaded_time)) : '-';
})
            ->addColumn('status_badge', function($user) {
                $color = $user->status === 'active' ? 'bg-emerald-50 text-emerald-600 dark:bg-white/10 dark:text-white' : 'bg-red-50 text-red-600 dark:bg-white/10 dark:text-white';
                return '<span class="inline-flex items-center gap-x-1.5 py-1.5 px-3 rounded-full text-[10px] font-medium '.$color.'"> <i class="fa-duotone fa-circle-check fa-lg"></i> '.ucfirst($user->status).'</span>';
            })
            ->addColumn('action', function($user) {
                return ' <div class="flex flex-col sm:inline-flex sm:flex-row rounded-lg gap-1">
                        <button id="'.$user->id.'" class="edit-user-btn cursor-pointer p-2 inline-flex items-center gap-x-2 bg-blue-500 text-white rounded-lg">
                            <i class="fa-regular fa-pen-to-square"></i>
                          </button> 
                        <button id="'.$user->id.'" class="delete-user-btn cursor-pointer p-2 inline-flex items-center gap-x-2 bg-[#fd397a] text-white rounded-lg">
                          <i class="fa-regular fa-trash-can"></i>
                        </button> 
                      </div>';
            })
            ->editColumn('phone', function($user) {
                if($user->phone === NULL) {
                    return '<span class="text-center">-</span>';
                } else {
                    return $user->phone;
                }
            })
            // ->editColumn('email', function($user) {
            //     return $user->email .
            //         '<button id="'.$user->id.'" class="user-overlay-right opacity-0 group-hover:opacity-100 transition-opacity absolute right-2 top-1/2 -translate-y-1/2 px-2 py-1 bg-white border-gray-100 dark:bg-neutral-700 border rounded-md text-xs flex items-center font-VietanamPro shadow-md">' .
            //             '<svg xmlns="http://www.w3.org/2000/svg" class="size-4 mr-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="3" rx="2"/><path d="M15 3v18"/><path d="m8 9 3 3-3 3"/></svg> Open' .
            //         '</button>';
            // })
            ->rawColumns(['name', 'email', 'phone', 'documents', 'uploaded_time','status_badge', 'action'])
            ->make(true);
    }


    public function storeUser(Request $request) {
        $customMessages = [
            'email.unique' => 'Email address already registered',
            'phone.unique' => 'Phone number already registered',
            'password.min' => 'Password must be at least 6 characters', 
            'license.required' => 'License is required', 
            '*.mimes' => 'Only JPEG, PNG, JPG, PDF and GIF images are allowed'
        ];
    
        $validator = Validator::make($request->all(), [
    'firstname' => 'required|string|max:50',
    'lastname' => 'required|string|max:50',
    'email' => 'required|email|unique:users',
    'phonecode' => 'required|string|max:5',
    'phone' => ['required', 'unique:users'],
    'password' => ['required'], 
    'license'      => 'required|mimes:jpeg,png,jpg,webp,pdf|max:10240',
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
            if ($request->hasFile('userimage')) {
                $imagePath = $request->file('userimage')->store('profile_images', 'public'); 
            } else {
                $seed = random_int(10000, 9999999); 
                $imagePath = "https://api.dicebear.com/9.x/dylan/svg?seed=".$seed."&backgroundColor=619eff,ffa6e6&facialHairProbability=0";
            }
    
             
            $licensePath = $request->file('license')->store('documents/license','public');
    
            $user = Sentinel::registerAndActivate([
                'image' => $imagePath,
                'email' => $request->email,
                'phone_code' => $request->phonecode,
                'phone' => $request->phone,
                'password' => $request->password,
                'first_name' => $request->firstname,
                'last_name' => $request->lastname, 
            ]);
            $role = Sentinel::findRoleBySlug('user');
            if ($role) {
                $role->users()->attach($user);
            } 
              
            DB::table('user_doc')->insert([ 
                'users_id' =>$user->id,
                'license' => $licensePath,
                'status' => 'verified'
            ]);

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

    public function fetchSingleUserDetails(Request $request)
    {
        $user = Sentinel::findById($request->id);
        return $user;
    }
public function edit(Request $request)
{
   
    $validated = $request->validate([
        'id' => 'required|integer|exists:users,id',
        'firstname' => 'required|string|max:255',
        'lastname' => 'required|string|max:255',
        'email' => 'required|email',
        'phonecode' => 'required', 
        'phone' => 'required' 
    ]);

    try {
       
        $user = Sentinel::findById($validated['id']);
        
        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'User not found'
            ], 404);
        }

        
        $user->first_name = $validated['firstname'];
        $user->last_name = $validated['lastname'];
        $user->phone_code = $validated['phonecode'];
    
         
        if ($user->email !== $validated['email']) {
            $user->email = $validated['email']; 
        }

        if ($user->phone !== $validated['phone']) {
            $user->phone = $validated['phone'];
        }
 
        if ($user->save()) {
            return response()->json([
                'success' => true,
                'message' => 'User updated successfully',
                'user' => $user
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Failed to update user'
        ], 500);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'An error occurred',
            'error' => $e->getMessage()
        ], 500);
    }
}

public function delete($id)
{
   
    
    try {
       
        $userToDelete = Sentinel::findById($id);

       
        if (!$userToDelete) {
            return response()->json([
                'success' => false,
                'message' => 'User not found'
            ], 404);
        }
  
         
 
        if ($userToDelete->delete()) {
            return response()->json([
                'success' => true,
                'message' => 'User deleted successfully'
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Failed to delete user'
        ], 500);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'An error occurred',
            'error' => $e->getMessage()
        ], 500);
    }
}








public function fetchUserDocuments(Request $request)
{
    $docs = DB::table('user_doc')
        ->where('users_id', $request->id)
        ->get();

    $html = '';
    $id = null;  

    if ($docs->isEmpty()) {
         $html = '
        <div class="flex flex-col items-center justify-center p-12">
            <div class="relative   h-40">
               <img src="'.asset('images/folders.png').'" class="h-40">
            </div>
            <h3 class="mt-6 font-Funnel text-xl font-semibold text-gray-700">No Documents Available!</h3>
            <p class="mt-2 text-gray-400 max-w-md text-center text-sm font-VietanamPro">This user hasn\'t uploaded any documents yet. Documents will appear here once submitted.</p>
        </div>  </div>';
    } else {
    
       
        foreach ($docs as $doc) {

            $id = $doc->id;  

             if($doc->status == 'verified')
              {
            $html .= '<div class="mt-2 font-VietanamPro bg-emerald-100 border border-emerald-200 text-sm text-emerald-800 rounded-lg p-4 dark:bg-emerald-800/10 dark:border-emerald-900 dark:text-emerald-500" role="alert" tabindex="-1" aria-labelledby="hs-soft-color-success-label">
            <span id="hs-soft-color-success-label" class="font-bold font-Poppins mr-1"><i class="fa-regular fa-check-circle"></i> Verified.</span> User Document Is Approved.
           </div>';
             }
             elseif($doc->status == 'pending')
             {
                $html .= '<div class="mt-2 font-VietanamPro bg-amber-100 border border-amber-200 text-sm text-amber-800 rounded-lg p-4 dark:bg-amber-800/10 dark:border-amber-900 dark:text-amber-500" role="alert" tabindex="-1" aria-labelledby="hs-soft-color-success-label">
                <span id="hs-soft-color-success-label" class="font-bold font-Poppins mr-1"><i class="fa-regular fa-exclamation-circle"></i> Action Required!</span> Please Either Accept The Document Or Reject It.
                </div>';

             }
             else{

                $html .= '<div class="mt-2 font-VietanamPro bg-red-100 border border-red-200 text-sm text-red-800 rounded-lg p-4 dark:bg-red-800/10 dark:border-red-900 dark:text-red-500" role="alert" tabindex="-1" aria-labelledby="hs-soft-color-success-label">
                <span id="hs-soft-color-success-label" class="font-bold font-Poppins mr-1"><i class="fa-regular fa-times-circle"></i> Document Rejected!</span> Below Document Is Invalid.
                </div>';

             }



            $html .= '<div class="relative grid grid-cols-1 gap-4 p-4 mt-6">';

            $html .= '  
              <div class="rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow duration-300 h-full">
  <img 
    src="' . Storage::url($doc->license) . '" 
    alt="License" 
    class="w-full h-full max-h-[calc(100vh-320px)] object-contain"
  >
</div>
        
 
         <a href="'.  Storage::url($doc->license)  .'" download="License_'.$id.'" class="absolute font-VietanamPro bottom-0 right-0 inline-flex items-center gap-x-1.5 py-1.5 px-3 rounded-full text-xs font-medium border border-gray-200 bg-white text-gray-800 shadow-2xs"><i class="fa-regular mr-1 fa-arrow-to-bottom"></i> Download</a>

         <button type="button" data-id="'.$id.'" data-src="'.Storage::url($doc->license).'"
  class="editDoc absolute bottom-0 left-0 inline-flex items-center gap-x-1.5 py-1.5 px-3 rounded-full text-xs font-medium border border-gray-200 bg-white text-gray-800 shadow-2xs">
  ✂️ Edit
</button>
 
        ';
        }
        $html .= '</div>';
    }

    return response()->json([
        'success' => true,
        'html' => $html,
        'id' => $id  
    ]);
}


 public function cropUserDocument(Request $request)
{
    $validator = Validator::make($request->all(), [
        'id'    => 'required|integer|exists:user_doc,id',
        'image' => 'required|string'  
    ], [
        'id.required'    => 'Document ID is required',
        'id.exists'      => 'Document not found',
        'image.required' => 'Image data is required',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'message' => $validator->errors()->first()
        ]);
    }

    try {
        DB::beginTransaction();

        $doc = DB::table('user_doc')->where('id', $request->id)->first();

        if (!$doc) {
            return response()->json([
                'success' => false,
                'message' => 'Document not found'
            ]);
        }

        $imageData = $request->input('image');
        $image = str_replace('data:image/png;base64,', '', $imageData);
        $image = str_replace(' ', '+', $image);
 
        $licensePath = $doc->license ?? 'documents/license/license_' . uniqid() . '.png';

   
        if ($doc->license && Storage::disk('public')->exists($doc->license)) {
            Storage::disk('public')->delete($doc->license);
        }
 
        Storage::disk('public')->put($licensePath, base64_decode($image));
 
        DB::table('user_doc')
            ->where('id', $request->id)
            ->update([
                'license' => $licensePath
            ]);

        DB::commit();

        return response()->json([
            'success' => true,
            'message' => 'Document updated successfully!',
            'url'     => Storage::url($licensePath),
        ]);
    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ]);
    }
}





    public function approveDoc(Request $request)
{
    $request->validate([
        'id' => 'required|integer|exists:user_doc,id',
    ]);

    DB::table('user_doc')
        ->where('id', $request->id)
        ->update(['status' => 'verified']);

         $userDoc = DB::table('user_doc')
        ->select('users_id')
        ->where('id', $request->id)
        ->first();

        $userInfo = Sentinel::findById($userDoc->users_id); 


         Mail::send('emails.document.verified', ['user' => $userInfo],
                function ($message) use ($userInfo) {
                    $message->to($userInfo->email, $userInfo->first_name . ' ' . $userInfo->last_name)
                        ->subject('Documents Verified');
                });

    return response()->json(['success' => true]);
}
 

public function rejectDoc(Request $request)
{
    $request->validate([
        'id' => 'required|integer|exists:user_doc,id',
    ]);
 
    DB::table('user_doc')
        ->where('id', $request->id)
        ->update(['status' => 'denied']);
 
    $userDoc = DB::table('user_doc')
        ->select('users_id')
        ->where('id', $request->id)
        ->first();

    if ($userDoc) {
        $userInfo = Sentinel::findById($userDoc->users_id); 

         
            Mail::send('emails.document.rejected', ['user' => $userInfo],
                function ($message) use ($userInfo) {
                    $message->to($userInfo->email, $userInfo->first_name . ' ' . $userInfo->last_name)
                        ->subject('Action Required: Your Goridez Document Needs Attention');
                });
            
            return response()->json(['success' => true, 'message' => 'Document rejected and user notified']);
        
    }

    return response()->json(['success' => false, 'message' => 'User not found'], 404);
}





    
    


}
