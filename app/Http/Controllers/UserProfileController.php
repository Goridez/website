<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class UserProfileController extends Controller
{
    public function showProfilePage() {
         
        return view('user.profile');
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
