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
use App\Services\ImageUploadService;
use App\Services\UserCreationService;
use App\Helpers\DataTableHelper;

class AdminController extends Controller
{
    use ImageUploadService;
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
                return DataTableHelper::statusBadge($user->status);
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
        $result = UserCreationService::createUser($request, 'admin', [], 'adminimage');
        return response()->json($result);
    }




     public function showProfilePage() {
         
        return view('admin.profile');
    }

    public function uploadImage(Request $request)
    {
        $user = Sentinel::check(); 
        return $this->uploadProfileImage($request, $user);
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
