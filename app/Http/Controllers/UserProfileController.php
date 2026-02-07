<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use App\Services\ImageUploadService;

class UserProfileController extends Controller
{
    use ImageUploadService;
    public function showProfilePage() {
         
        return view('user.profile');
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
            'phone' => 'required'
        ]);

        $user = Sentinel::check(); 
        DB::table('users')
        ->where('id', $user->id)
       ->update([
            'first_name' => $validated['firstname'],
            'last_name' => $validated['lastname'],
            'phone' => $validated['phone']
       ]);

        return response()->json(['message' => 'Profile Updated Successfully']);
    }





}
