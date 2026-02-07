<?php

namespace App\Services;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;

class UserCreationService
{
    /**
     * Validate and create a new user with role assignment
     * 
     * @param Request $request
     * @param string $roleSlug Role slug (admin, user, vendor, etc.)
     * @param array $additionalValidation Additional validation rules
     * @param string $imageFieldName Name of the image field in the request
     * @param bool $autoCommit Whether to commit the transaction automatically
     * @return array
     */
    public static function createUser(
        Request $request, 
        string $roleSlug, 
        array $additionalValidation = [], 
        string $imageFieldName = 'userimage',
        bool $autoCommit = true
    ) {
        $customMessages = [
            'email.unique' => 'Email address already registered',
            'phone.unique' => 'Phone number already registered',
            'password.min' => 'Password must be at least 6 characters',
            'aadhaar_card.required' => 'Aadhaar Card is required',
            'pan_card.required' => 'PAN Card is required',
            'license.required' => 'License is required',
            '*.image' => 'The file must be an image',
            '*.mimes' => 'Only JPEG, PNG, JPG, PDF and GIF images are allowed'
        ];

        $baseValidation = [
            'firstname' => 'required|string|max:50',
            'lastname' => 'required|string|max:50',
            'email' => 'required|email|unique:users',
            'phonecode' => 'required|string|max:5',
            'phone' => ['required', 'unique:users'],
            'password' => ['required']
        ];

        $validationRules = array_merge($baseValidation, $additionalValidation);

        $validator = Validator::make($request->all(), $validationRules, $customMessages);

        if ($validator->fails()) {
            return [
                'success' => false,
                'message' => $validator->errors()->first()
            ];
        }

        try {
            DB::beginTransaction();

            // Handle profile image
            $imagePath = self::handleProfileImage($request, $imageFieldName);

            // Register and activate user
            $user = Sentinel::registerAndActivate([
                'image' => $imagePath,
                'email' => $request->email,
                'phone_code' => $request->phonecode,
                'phone' => $request->phone,
                'password' => $request->password,
                'first_name' => $request->firstname,
                'last_name' => $request->lastname,
            ]);

            // Assign role
            $role = Sentinel::findRoleBySlug($roleSlug);
            if ($role) {
                $role->users()->attach($user);
            }

            // Mark email and phone as verified
            DB::table('users')
                ->where('id', $user->id)
                ->update([
                    'email_verified' => 'yes',
                    'phone_verified' => 'yes',
                ]);

            if ($autoCommit) {
                DB::commit();
            }

            return [
                'success' => true,
                'message' => ucfirst($roleSlug) . ' created successfully',
                'user' => $user
            ];
        } catch (\Exception $e) {
            if ($autoCommit) {
                DB::rollBack();
            }
            return [
                'success' => false,
                'message' => 'Error creating user: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Handle profile image upload or generate default avatar
     * 
     * @param Request $request
     * @param string $imageFieldName
     * @return string
     */
    private static function handleProfileImage(Request $request, string $imageFieldName)
    {
        if ($request->hasFile($imageFieldName)) {
            return $request->file($imageFieldName)->store('profile_images', 'public');
        }

        // Use random_bytes for cryptographically secure random generation
        $seed = bin2hex(random_bytes(8));
        return "https://api.dicebear.com/9.x/dylan/svg?seed=" . $seed . "&backgroundColor=619eff,ffa6e6&facialHairProbability=0";
    }
}
