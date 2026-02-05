<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Validator; 
use Illuminate\Validation\ValidationException;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel; 
use Carbon\Carbon; 
use Illuminate\Support\Facades\Log;

class SettingsController extends Controller
{
    public function showSettings(){
        $settings = DB::table('settings')->first();
        $payment_settings = DB::table('payment_settings')->first();
        return view('admin.settings',compact('settings','payment_settings'));
    }
public function saveBookingSettings(Request $request)
{
    $request->validate([
        'disabled_dates' => 'nullable|string',
    ]);

    DB::table('settings')->update([
        'showdiscount' => $request->showdiscount,
        'bookinggap' => $request->booking_gap,
    ]);

    if ($request->filled('disabled_dates')) {
        $datesInput = $request->input('disabled_dates');
        $datesArray = array_map('trim', explode(',', $datesInput));
        $datesArray = array_filter($datesArray);
        $datesJson = json_encode(array_values($datesArray));

        DB::table('settings')->update([
            'disabled_dates' => $datesJson,
        ]);
    } else { 
        DB::table('settings')->update([
            'disabled_dates' => null,
        ]);
    }

    return response()->json([
        'success' => true
    ]);
}





 public function sitemapUpload(Request $request)
    {
       
        $validator = Validator::make($request->all(), [
            'file' => 'required|file|mimes:xml|max:2048',  
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->errors()->first()
            ], 422);
        }

        try { 
            $file = $request->file('file'); 
            $file->move(public_path(), 'sitemap.xml');
            
            return response()->json([
                'success' => true,
                'message' => 'Sitemap uploaded successfully!',
                'path' => asset('sitemap.xml')
            ]);
            
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error uploading file: ' . $e->getMessage()
            ], 500);
        }
    }



public function updatePaymentType(Request $request)
{
   $validated = $request->validate([
        'payment_type' => 'required|in:full,partial'
    ]);
     
    DB::table('payment_settings') 
        ->update(['payment_type' => $validated['payment_type']]);
    
    return response()->json(['success' => true]);
}


}
