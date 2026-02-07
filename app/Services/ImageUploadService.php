<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

trait ImageUploadService
{
    /**
     * Upload profile image and update user record
     * 
     * @param Request $request
     * @param object $user User object with id and image properties
     * @param string $tableName Database table name (default: 'users')
     * @return \Illuminate\Http\JsonResponse
     */
    public function uploadProfileImage(Request $request, $user, $tableName = 'users')
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,webp'
        ]);

        if ($request->hasFile('image')) { 
            // Delete old image if it exists and is not a URL
            if ($user->image && !Str::startsWith($user->image, ['http://', 'https://'])) {
                Storage::delete($user->image);
            }

            $path = $request->file('image')->store('profile_images', 'public');
            
            DB::table($tableName)
                ->where('id', $user->id)
                ->update(['image' => $path]);
            
            return response()->json([
                'image_url' => Storage::url($path)
            ]);
        }

        return response()->json(['error' => 'Image upload failed'], 400);
    }
}
