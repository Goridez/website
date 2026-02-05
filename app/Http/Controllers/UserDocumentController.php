<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessUserDocuments;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\Storage;
// use Yaza\LaravelGoogleDriveStorage\Gdrive;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;

class UserDocumentController extends Controller
{
    public function showDocumentPage() {
        $user = Sentinel::check();
        $kyc = DB::table('user_doc')
        ->where('users_id', $user->id) 
        ->first();
        return view('user.documents',compact('kyc'));
    }

    public function storeUserDoc(Request $request)
{
    $customMessages = [  
        'license.required' => 'License is required',
        '*.image' => 'The file must be an image',
        '*.mimes' => 'Only JPEG, PNG, JPG , PDF formats are allowed'
    ];
    
    $validator = Validator::make($request->all(), [  
        'license' => 'required|mimes:jpeg,png,jpg,pdf',
    ], $customMessages);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'message' => $validator->errors()->first()
        ]);
    }

    try {
        DB::beginTransaction(); 

        $user = Sentinel::check(); 
        $licensePath = $request->file('license')->store('documents/license','public');

        $file = $request->file('license'); 

          $uniqueId = substr(uniqid(), -6); 
          $drivealias = str_replace(' ', '_', $user->first_name) . '_' . 
                   str_replace(' ', '_', $user->last_name) . '_' . 
                   $uniqueId . '.' . 
                   $file->getClientOriginalExtension();


       
        $existingDoc = DB::table('user_doc')->where('users_id', $user->id)->first(); 
        if ($existingDoc) { 
            DB::table('user_doc')
                ->where('users_id', $user->id)
                ->update([ 
                    'license' => $licensePath,
                    'drivealias' => $drivealias,
                    'status' => 'pending', 
                ]);
        } else { 
            DB::table('user_doc')->insert([
                  'users_id' => $user->id, 
                  'drivealias' => $drivealias,
                  'license' => $licensePath,
                  'status' => 'pending', 
            ]);
        }

        DB::commit();
        
        

        // $path = 'Customer Documents/' . $drivealias;
        // Gdrive::put($path, $file);
            
        
        ProcessUserDocuments::dispatch($user);
        return response()->json([
            'success' => true,
            'message' => "Documents Uploaded Successfully!"
        ]);

    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ]);
    }
}

}
