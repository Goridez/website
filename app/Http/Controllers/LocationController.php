<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Carbon;

class LocationController extends Controller
{
    
    public function getLocations()
    {
        $locations = DB::table('location')
            ->select([
                'id',
                'name',
                'status'
            ])
            ->orderBy('id', 'asc');

        return DataTables::of($locations) 
            ->addColumn('status_badge', function($location) {
                $color = $location->status === 'active' ? 'bg-emerald-50 text-emerald-600 dark:bg-white/10 dark:text-white' : 'bg-red-50 text-red-600 dark:bg-white/10 dark:text-white';
                return '<span class="inline-flex items-center gap-x-1.5 py-1.5 px-3 rounded-full text-[10px] font-medium '.$color.'"> <i class="fa-duotone fa-circle-check fa-lg"></i> '.ucfirst($location->status).'</span>';
            })
            ->addColumn('action', function($location) {
                return ' <div class="flex flex-col sm:inline-flex sm:flex-row rounded-lg   gap-1">

                <button id="'.$location->id.'" type="button" class="assign-location cursor-pointer text-xs p-2  inline-flex items-center gap-x-2 bg-blue-800 text-white  rounded-lg" >
                          <i class="fa-regular fa-location-plus"></i> Add Pick-Drop
                        </button> 

                        <button id="'.$location->id.'" type="button" class="assign-destination cursor-pointer text-xs p-2  inline-flex items-center gap-x-2 bg-orange-500 text-white  rounded-lg" >
                          <i class="fa-duotone fa-location"></i> Destination
                        </button> 
 
                        <button id="'.$location->id.'" type="button" class="cursor-pointer p-3  inline-flex items-center gap-x-2 bg-rose-500 text-white  rounded-lg delete-location">
                          <i class="fa-regular   fa-trash-can"></i>
                        </button> 
                      </div>';
            })
            
            ->rawColumns(['status_badge', 'action'])
            ->make(true);
    }


  public function addLocation(Request $request)
  {
    $validated = $request->validate([
      'name' => 'required|string|max:255|unique:location,name'
  ]);

  $id = DB::table('location')->insertGetId([ 
      'name' => $validated['name'], 
  ]);

  return response()->json([
      'success' => true,
      'message' => 'Location Added Successfully'
  ]);
  }




  public function addPickDropLocation(Request $request)
  {
    $validated = $request->validate([
      'name' => 'required|string|max:255|unique:pick_drop_location,name'
  ]);

  $id = DB::table('pick_drop_location')->insertGetId([
      'location_id' => $request->location_id, 
      'name' => $validated['name'], 
  ]);

  return response()->json([
      'success' => true,
      'message' => 'Location Added Successfully',
      'id' => $id,
      'name' => $validated['name']
  ]);
  }

  public function getPickDropData(Request $request)
{
  $locations = DB::table('pick_drop_location')
  ->select('id', 'name', 'location_id')
  ->orderBy('id', 'asc')
  ->where('location_id', $request->location_id)
  ->get();

return response()->json([
  'success' => true,
  'locations' => $locations
]);
}



public function deleteLocation($id)
    {
        $manufacturer = DB::table('location')->find($id);

        if (!$manufacturer) {
            return response()->json([
                'message' => 'Location not found'
            ]);
        }

        DB::table('location')->where('id', $id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Location deleted successfully'
        ]);
    }


    public function deletePickdrop($id)
    {
        $manufacturer = DB::table('pick_drop_location')->find($id);

        if (!$manufacturer) {
            return response()->json([
                'message' => 'Pick Drop not found'
            ]);
        }

        DB::table('pick_drop_location')->where('id', $id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Pick Drop deleted successfully'
        ]);
    }





  public function addDestination(Request $request)
  {
    $validated = $request->validate([
      'name' => 'required|string|max:255'
  ]);

  $id = DB::table('destination')->insertGetId([
      'location_id' => $request->location_id, 
      'name' => $validated['name'], 
  ]);

  return response()->json([
      'success' => true,
      'message' => 'Destination Added Successfully',
      'id' => $id,
      'name' => $validated['name']
  ]);
  }

  public function getDestinationData(Request $request)
{
  $locations = DB::table('destination')
  ->select('id', 'name', 'location_id')
  ->orderBy('id', 'asc')
  ->where('location_id', $request->location_id)
  ->get();

return response()->json([
  'success' => true,
  'locations' => $locations
]);
}

public function deleteDestination($id)
{
    $manufacturer = DB::table('destination')->find($id);

    if (!$manufacturer) {
        return response()->json([
            'message' => 'Destination not found'
        ]);
    }

    DB::table('destination')->where('id', $id)->delete();

    return response()->json([
        'success' => true,
        'message' => 'Destination deleted successfully'
    ]);
}



}
