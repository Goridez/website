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

class WebsiteController extends Controller
{

    public function showOffer()
    {
         return view('admin.offer');
    }

     public function showNewsLetter()
    {

        return view('admin.newsletter');
       
    }

     public function showContact()
    {
         return view('admin.contact');
    }

    
    public function fetchNewsLetter()
    {
        $newsletters = DB::table('newsletters')
        ->select([
            'id',
            'email'
        ]);

    return DataTables::of($newsletters)->make(true);
    }



public function fetchContact()
{
    $users = DB::table('contact')
        ->select([
            'id', 
            'first_name',
            'last_name',
            DB::raw("CONCAT('+', phone_code, ' ', phone) as phone"),
            'email',
            'message',
            'label',
            'created'
        ])
        ->orderBy('id','desc');

    return DataTables::of($users)
        ->addColumn('name', function ($user) {
            return '<div class="flex items-center">' .
                        e($user->first_name) . ' ' . e($user->last_name) .
                   '</div>';
        })
        ->editColumn('created', function ($user) {
            return \Carbon\Carbon::parse($user->created)->format('d M Y, h:i A');
        })
       ->addColumn('action', function ($user) {
    if ($user->label === 'unread') {
        return '<div class="flex flex-col sm:inline-flex sm:flex-row rounded-lg gap-1" id="markasReadContainer">
                    <button type="button" class="cursor-pointer text-xs p-2 inline-flex items-center gap-x-2 bg-orange-500 text-white rounded-lg mark-as-read" data-id="' . $user->id . '">
                        <i class="fa-regular fa-circle-check"></i> Mark As Read
                    </button>
                </div>';
    } else {
        return '<div class="flex flex-col sm:inline-flex sm:flex-row rounded-lg gap-1">
                    <button type="button" class="cursor-pointer   text-xs p-2 inline-flex items-center gap-x-2 bg-emerald-500 text-white rounded-lg">
                        <i class="fa-solid fa-circle-check"></i> Contacted
                    </button>
                </div>';
    }
})
        ->rawColumns(['name', 'action'])
        ->make(true);
}

public function markAsRead(Request $request) 
{
    $updated = DB::table('contact')
        ->where('id', $request->id)
        ->update(['label' => 'contacted']);

    if ($updated) {
        return response()->json(['success' => true]);
    }

    return response()->json(['success' => false]);
}
public function savecontact(Request $request)
{ 
    $validator = Validator::make($request->all(), [
        'firstname' => 'required|string|max:255',
        'lastname' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'phonecode' => 'required|string|max:10',
        'phone' => 'required|string|max:20',
        'message' => 'required|string|max:2000',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'errors' => $validator->errors()
        ], 422);
    }

    try { 
        $id = DB::table('contact')->insert([
            'first_name' => $request->firstname,
            'last_name' => $request->lastname,
            'email' => $request->email,
            'phone_code' => $request->phonecode,
            'phone' => $request->phone,
            'message' => $request->message  
        ]);
 
        $contactData = [
            'first_name' => $request->firstname,
            'last_name' => $request->lastname,
            'email' => $request->email,
            'phone' => $request->phonecode . $request->phone,
            'message' => $request->message
        ];
 
        Mail::send('emails.admin.contact', ['contact' => $contactData],
            function ($message) use ($contactData) {
                $message->to('gorideznortheast@gmail.com', 'Goridez Admin')
                    ->subject('New Contact Message Received');
                 
                $message->replyTo($contactData['email'], $contactData['first_name'] . ' ' . $contactData['last_name']);
            });

        return response()->json([
            'success' => true,
            'message' => 'Thank you for contacting us! We will get back to you soon.', 
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage()
        ], 500);
    }
}


 public function subscribe(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);
 
        $exists = DB::table('newsletters')->where('email', $request->email)->exists();

        if ($exists) {
            return response()->json(['status' => 'exists']);
        }
 
        DB::table('newsletters')->insert([
            'email' => $request->email
        ]);

        return response()->json(['status' => 'subscribed']);
    }

}
