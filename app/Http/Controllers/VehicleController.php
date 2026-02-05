<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Cartalyst\Sentinel\Laravel\Facades\Sentinel;
use Yajra\DataTables\DataTables;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Support\Carbon;

class VehicleController extends Controller
{


    /*------------------------------------------------------
                     VEHICLE  SECTION
    --------------------------------------------------------*/

    // RETURNS VIEW THE ADD VEHICLE FORM WITH NESSECERY DATA
    public function addvehicle()
    {
        $manufacturers = DB::table('car_manufacturer')
            ->orderBy('id', 'asc')
            ->get();

            $carmodels = DB::table('car_model')
            ->leftJoin('car_manufacturer', 'car_model.manufacturer_id', '=', 'car_manufacturer.id')
            ->select(
                'car_model.id',
                'car_model.name',
                'car_manufacturer.name as manufacturer_name'
            )
            ->orderBy('car_model.id', 'asc')
            ->get();

            $categories = DB::table('car_category')
            ->orderBy('id', 'asc')
            ->get();

    return view('admin.addvehicle', compact('manufacturers', 'carmodels', 'categories'));
    } 

    // STORE VEHICLE POST METHOD   
    public function storeVehicle(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'manufacturer_id' => 'required|integer|exists:car_manufacturer,id',
            'category_id' => 'required|integer|exists:car_category,id',
            'car_model_id' => 'required|integer|exists:car_model,id',  
            'fuel_type' => ['required', Rule::in(['petrol', 'diesel'])],
            'transmission' => ['required', Rule::in(['manual', 'automatic'])],
            'drive' => 'required|string|max:10',
            'fuel_capacity' => 'required|integer|min:1|max:99999',
            'airbags' => 'required|integer|min:0|max:99',
            'security_deposit' => 'required|numeric|min:0',
            'seats' => 'required|integer|min:1|max:99',
            'thumbnail' => 'required'
        ]);

        try {
            
           $path = $request->file('thumbnail')->store('vehicle', 'public'); 
 
            $vehicleId = DB::table('vehicle')->insertGetId([
                'thumbnail' => $path,
                'name' => $validated['name'],
                'manufacturer_id' => $validated['manufacturer_id'],
                'category_id' => $validated['category_id'],
                'car_model_id' => $validated['car_model_id'],
                'fuel_type' => $validated['fuel_type'],
                'transmission' => $validated['transmission'],
                'drive' => $validated['drive'],
                'fuel_capacity' => $validated['fuel_capacity'],
                'airbags' => $validated['airbags'],
                'security_deposit' => $validated['security_deposit'],
                'seats' => $validated['seats']
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Vehicle added successfully',
                'id' => $vehicleId
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage()
            ], 500);
        }
    }


public function editVehicle(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:100',
        'manufacturer_id' => 'required|integer|exists:car_manufacturer,id',
        'category_id' => 'required|integer|exists:car_category,id',
        'car_model_id' => 'required|integer|exists:car_model,id',  
        'fuel_type' => ['required', Rule::in(['petrol', 'diesel'])],
        'transmission' => ['required', Rule::in(['manual', 'automatic'])],
        'drive' => 'required|string|max:10',
        'fuel_capacity' => 'required|integer|min:1|max:99999',
        'airbags' => 'required|integer|min:0|max:99',
        'security_deposit' => 'required|numeric|min:0',
        'seats' => 'required|integer|min:1|max:99',
        'thumbnail' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10048'  
    ]);

    try {
        $vehicleData = [
            'name' => $validated['name'],
            'manufacturer_id' => $validated['manufacturer_id'],
            'category_id' => $validated['category_id'],
            'car_model_id' => $validated['car_model_id'],
            'fuel_type' => $validated['fuel_type'],
            'transmission' => $validated['transmission'],
            'drive' => $validated['drive'],
            'fuel_capacity' => $validated['fuel_capacity'],
            'airbags' => $validated['airbags'],
            'security_deposit' => $validated['security_deposit'],
            'seats' => $validated['seats']
        ];
 
        if ($request->hasFile('thumbnail')) {
            $path = $request->file('thumbnail')->store('vehicle', 'public');
            $vehicleData['thumbnail'] = $path;
        } 
        DB::table('vehicle')
            ->where('id', $request->vehicle_id)
            ->update($vehicleData);

        return response()->json([
            'success' => true,
            'message' => 'Vehicle updated successfully'
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Error: ' . $e->getMessage()
        ], 500);
    }
}


public function deleteVehicle($id)
{ 
    try {
        DB::beginTransaction();
 
        $deleted = DB::table('vehicle')
            ->where('id', $id)
            ->delete();

        if ($deleted) {
            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Vehicle deleted successfully'
            ]);
        }

        DB::rollBack();
        return response()->json([
            'success' => false,
            'message' => 'Failed to delete Vehicle'
        ], 500);

    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
            'success' => false,
            'message' => 'An error occurred while deleting vendor',
            'error' => $e->getMessage()
        ], 500);
    }
}








   // ADD CAR MANUFACTURER POST METHOD
    public function addCarManufacturer(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255|unique:car_manufacturer,name'
    ]);
 
    $id = DB::table('car_manufacturer')->insertGetId([
        'name' => $validated['name'], 
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Manufacturer Added Successfully',
        'id' => $id,
        'name' => $validated['name']
    ]);
}

 // DELETE CAR MANUFACTURER DELETE METHOD
    public function deleteCarManufacturer($id)
    {
        $manufacturer = DB::table('car_manufacturer')->find($id);

        if (!$manufacturer) {
            return response()->json([
                'message' => 'Manufacturer not found'
            ]);
        }

        DB::table('car_manufacturer')->where('id', $id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Manufacturer deleted successfully'
        ]);
    }





// ADD CAR MODEL POST METHOD
    public function addCarModel(Request $request)
    {
        try {
            $validated = $request->validate([
                'manufacturer_id' => 'required|exists:car_manufacturer,id',
                'name' => 'required|string|max:255|unique:car_model,name'
            ]);
     
            $manufacturerId = $validated['manufacturer_id'];
            $modelName = $validated['name'];
            
            $carModelId = DB::table('car_model')->insertGetId([
                'manufacturer_id' => $manufacturerId,
                'name' => $modelName
            ]);
     
            $manufacturer = DB::table('car_manufacturer')
                ->where('id', $manufacturerId)
                ->first();
    
            return response()->json([
                'success' => true,
                'message' => 'Car Model Added Successfully',
                'id' => $carModelId,
                'name' => $modelName,
                'manufacturer' => [
                    'name' => $manufacturer->name ?? 'Unknown Manufacturer'
                ]
            ]);
    
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation Error',
                'errors' => $e->validator->errors()->messages()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Server Error: ' . $e->getMessage()
            ], 500);
        }
    }

// DELETE CAR MODEL DELETE METHOD
    public function deleteCarModel($id)
    {
        $model = DB::table('car_model')->find($id);

        if (!$model) {
            return response()->json([
                'message' => 'Model not found'
            ]);
        }

        DB::table('car_model')->where('id', $id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Model deleted successfully'
        ]);
    }
 

// ADD CAR CATEGORY POST METHOD
    public function addCarCategory(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:car_category,name'
        ]);
     
        $id = DB::table('car_category')->insertGetId([
            'name' => $validated['name'], 
        ]);
    
        return response()->json([
            'success' => true,
            'message' => 'Category Added Successfully',
            'id' => $id,
            'name' => $validated['name']
        ]);
    }
    
     // DELETE CAR CATEGORY DELETE METHOD
        public function deleteCarcategory($id)
        {
            $category = DB::table('car_category')->find($id);
    
            if (!$category) {
                return response()->json([
                    'message' => 'Category not found'
                ]);
            }
    
            DB::table('car_category')->where('id', $id)->delete();
    
            return response()->json([
                'success' => true,
                'message' => 'Category deleted successfully'
            ]);
        }
    


        public function editVehicleShow($id)
        {
            $vehicledata = DB::table('vehicle')
             ->where('id',$id)
            ->first();

             $manufacturers = DB::table('car_manufacturer')
            ->orderBy('id', 'asc')
            ->get();

            $carmodels = DB::table('car_model')
            ->leftJoin('car_manufacturer', 'car_model.manufacturer_id', '=', 'car_manufacturer.id')
            ->select(
                'car_model.id',
                'car_model.name',
                'car_manufacturer.name as manufacturer_name'
            )
            ->orderBy('car_model.id', 'asc')
            ->get();

            $categories = DB::table('car_category')
            ->orderBy('id', 'asc')
            ->get();

    return view('admin.editvehicle', compact('vehicledata','manufacturers', 'carmodels', 'categories'));

            
        }



     /*------------------------------------------------------
                LIST     VEHICLE  SECTION
     --------------------------------------------------------*/

    public function listVehicle()
    {
        return view('admin.listVehicle');
    }

    public function viewVehicle()
    {
        return view('admin.viewvehicle');
    }


 
public function getVehicleNames()
{
    $vehicles = DB::table('vehicle')
        ->select([
            'vehicle.id',
            'vehicle.thumbnail',
            'vehicle.name',
            'car_manufacturer.name as manufacturer_name',  
            'car_model.name as model_name',
            'vehicle.fuel_type', 
            'vehicle.transmission', 
            'vehicle.seats',
            'vehicle.status',
        ])
        ->join('car_manufacturer', 'vehicle.manufacturer_id', '=', 'car_manufacturer.id') 
        ->join('car_category', 'vehicle.category_id', '=', 'car_category.id')
        ->join('car_model', 'vehicle.car_model_id', '=', 'car_model.id');

    return DataTables::of($vehicles)
        ->addColumn('name', function ($vehicle) {
          
            return '<div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <img class="inline h-16 w-16 object-contain mr-2" src="' . Storage::url($vehicle->thumbnail)  .'">
                            ' . $vehicle->name.'  
                        </div>
                    </div>';
        })
         
        ->addColumn('action', function($vehicle) {
            return        '<div class="flex flex-col sm:inline-flex sm:flex-row rounded-lg gap-1">

                       <div class="hs-tooltip">
                           <a href="'.route('admin.assignvehicle', $vehicle->id).'" class="hs-tooltip-toggle  cursor-pointer py-[9px] px-3 inline-flex items-center gap-x-2 bg-blue-800 text-white rounded-lg">
                          <i class="fa-regular fa-puzzle-piece"></i> Assign

                           <span class="hs-tooltip-content  hs-tooltip-shown:opacity-100 hs-tooltip-shown:visible opacity-0 transition-opacity font-Poppins inline-block absolute invisible z-10 py-1 px-2 bg-gray-900 text-[10px] font-medium text-white rounded-md shadow-2xs dark:bg-neutral-700" role="tooltip">
                               Assign Vehicle
                           </span>
                          </a> 
                          </div>

 


                          <div class="hs-tooltip ">
                          <a href="'.route('vehiclename.edit.show',['id' => $vehicle->id]).'" class="hs-tooltip-toggle  cursor-pointer py-3 px-3 inline-flex items-center gap-x-2 bg-orange-500 text-white rounded-lg">
                          <i class="fa-regular fa-pen-to-square"></i>
                          <span class="hs-tooltip-content  hs-tooltip-shown:opacity-100 hs-tooltip-shown:visible opacity-0 transition-opacity font-Poppins inline-block absolute invisible z-10 py-1 px-2 bg-gray-900 text-[10px] font-medium text-white rounded-md shadow-2xs dark:bg-neutral-700" role="tooltip">
                               Edit Vehicle
                           </span>
                          </a> 
                          </div>

                          <div class="hs-tooltip">
                          <button id="'.$vehicle->id.'" type="button" class="delete-vehicle-btn hs-tooltip-toggle  cursor-pointer py-3 px-3 inline-flex items-center gap-x-2 bg-[#fd397a] text-white rounded-lg">
                          <i class="fa-regular fa-trash-can"></i>
                          <span class="hs-tooltip-content  hs-tooltip-shown:opacity-100 hs-tooltip-shown:visible opacity-0 transition-opacity font-Poppins inline-block absolute invisible z-10 py-1 px-2 bg-gray-900 text-[10px] font-medium text-white rounded-md shadow-2xs dark:bg-neutral-700" role="tooltip">
                               Delete Vehicle
                           </span>
                           </button> 
                           </div>
                    </div>';
        })
        ->editColumn('fuel_type', function ($vehicle) {
            return ucfirst($vehicle->fuel_type);
        })
         ->editColumn('transmission', function ($vehicle) {
            return ucfirst($vehicle->transmission);
        })
        ->rawColumns(['name','action'])
        ->make(true);
}




    /*------------------------------------------------------
                   VEHICLE VARIANT  SECTION
    --------------------------------------------------------*/

    public function viewAddVariant()
    {
        $variants = DB::table('variants')
            ->orderBy('id', 'asc')
            ->get();
    
            $vehicles = DB::table('vehicle')
            ->orderBy('id', 'desc')
            ->get();
     
    
    return view('admin.addvariant', compact('variants','vehicles'));
    } 
    
    
    
    public function getVariantNames()
    {
        $variants = DB::table('variants')
            ->select([
                'variants.id', 
                'vehicle.name', 
                'variants.name as variant_name',
                'variants.weekday_hourly_rate'
            ])
            ->join('vehicle', 'variants.vehicle_id', '=', 'vehicle.id')
            ->orderBy('id','desc');
    
        return DataTables::of($variants)
             
            ->addColumn('action', function($variant) {
                return        '<div class="flex flex-col sm:inline-flex sm:flex-row rounded-lg gap-1">
     
                              <div class="hs-tooltip ">
                              <button type="button" id="'.$variant->id.'" class="hs-tooltip-toggle edit-variant-btn  cursor-pointer py-3 px-3 inline-flex items-center gap-x-2 bg-blue-500 text-white rounded-lg">
                              <i class="fa-regular fa-pen-to-square"></i>
                              <span class="hs-tooltip-content  hs-tooltip-shown:opacity-100 hs-tooltip-shown:visible opacity-0 transition-opacity font-Poppins inline-block absolute invisible z-10 py-1 px-2 bg-gray-900 text-[10px] font-medium text-white rounded-md shadow-2xs dark:bg-neutral-700" role="tooltip">
                                   Edit 
                               </span>
                              </button> 
                              </div>
    
                              <div class="hs-tooltip">
                              <button id="'.$variant->id.'" type="button" class="hs-tooltip-toggle delete-variant-btn  cursor-pointer py-3 px-3 inline-flex items-center gap-x-2 bg-[#fd397a] text-white rounded-lg">
                              <i class="fa-regular fa-trash-can"></i>
                              <span class="hs-tooltip-content  hs-tooltip-shown:opacity-100 hs-tooltip-shown:visible opacity-0 transition-opacity font-Poppins inline-block absolute invisible z-10 py-1 px-2 bg-gray-900 text-[10px] font-medium text-white rounded-md shadow-2xs dark:bg-neutral-700" role="tooltip">
                                   Delete
                               </span>
                               </button> 
                               </div>
                        </div>';
            }) 
            ->rawColumns([ 'action'])
            ->make(true);
    }
    
    
    public function storeVariant(Request $request)
        {
          
            $validator = Validator::make($request->all(), [
                'vehicle_id' => 'required|exists:vehicle,id',
                'variant' => 'required|string|max:255',
                'rateperday' => 'required|numeric|min:0',
                'hourlyrate' => 'required|numeric|min:0',
            ]);
    
            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation error',
                    'errors' => $validator->errors()
                ]);
            }
    
            try { 
                $dailyRate = (float) $request->rateperday;
                $hourlyRate = (float) $request->hourlyrate;
                 
                $calculatedHourlyRate = $dailyRate / 24;
                $difference = abs($calculatedHourlyRate - $hourlyRate);
                
                if ($difference > 0.015) { 
                    return response()->json([
                        'success' => false,
                        'message' => 'Hourly rate calculation is incorrect'
                    ]);
                }
     
                 DB::table('variants')->insert([
                    'vehicle_id' => $request->vehicle_id,
                    'name' => $request->variant,
                    'weekday_hourly_rate' => $hourlyRate,
                    'rate_per_day' => $dailyRate
                    
                ]);
    
                return response()->json([
                    'success' => true,
                    'message' => 'Variant added successfully'
                ]);
            } catch (\Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to add variant',
                    'error' => $e->getMessage()
                ]);
            }
        }
    
public function fetchSingleVariant(Request $request)
{
    $request->validate([
        'id' => 'required|integer|exists:variants,id'
    ]);

    try {
      
        $variant = DB::table('variants')  
            ->where('variants.id', $request->id)
            ->first();

        if (!$variant) {
            return response()->json([
                'success' => false,
                'message' => 'Variant not found'
            ], 404);
        }
 
        $response = [
            'id' => $variant->id,
            'vehicle_id' => $variant->vehicle_id,
            'name' => $variant->name,
            'weekday_hourly_rate' => $variant->weekday_hourly_rate, 
            'rate_per_day' => $variant->rate_per_day,
            'over_rate' => $variant->over_rate
        ];

        return response()->json([
            'success' => true,
            'variant' => $response
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Failed to fetch variant',
            'error' => $e->getMessage()
        ], 500);
    }
}


public function editVariant(Request $request)
{
    $validated = $request->validate([
        'id' => 'required|integer|exists:variants,id',
        'vehicle_id' => 'required|exists:vehicle,id',
        'variant' => 'required|string|max:255',
        'rateperday' => 'required|numeric|min:1',
        'hourlyrate' => 'required|numeric|min:1',
        'overrateperday' => 'required|numeric|min:0',
    ]);

    try {
        DB::beginTransaction();

        $updated = DB::table('variants')
            ->where('id', $validated['id'])
            ->update([
                    'vehicle_id' => $validated['vehicle_id'],
                    'name' => $validated['variant'],
                    'weekday_hourly_rate' => $validated['hourlyrate'],
                    'rate_per_day' => $validated['rateperday'],
                    'over_rate' => $validated['overrateperday']
            ]);
           DB::commit();
       
            return response()->json([
                'success' => true,
                'message' => 'Variant updated successfully'
            ]);
         

         
    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
            'success' => false,
            'message' => 'An error occurred while updating variant',
            'error' => $e->getMessage()
        ], 500);
    }
}

public function deleteVariant($id)
{ 
    try {
        DB::beginTransaction();
 
        $deleted = DB::table('variants')
            ->where('id', $id)
            ->delete();

        if ($deleted) {
            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Variant deleted successfully'
            ]);
        }

        DB::rollBack();
        return response()->json([
            'success' => false,
            'message' => 'Failed to delete variant'
        ], 500);

    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
            'success' => false,
            'message' => 'An error occurred while deleting variant',
            'error' => $e->getMessage()
        ], 500);
    }
}



    







    /*------------------------------------------------------
                     ASSIGN VEHICLE  SECTION
    --------------------------------------------------------*/


public function viewAssignVehicle($id)
{
     
        $vehicle = DB::table('vehicle')->find($id); 
        if (!$vehicle) {
            abort(404);
        } 
        $locations = DB::table('location')
        ->orderBy('id', 'asc')
        ->get();

        $variants = DB::table('variants')
        ->where('vehicle_id',$id)
        ->orderBy('id', 'asc')
        ->get();

         $vendors = DB::table('vendor') 
        ->orderBy('id', 'asc')
        ->get();

        $colors = DB::table('car_color') 
        ->orderBy('id', 'asc')
        ->get();

        return view('admin.assignvehicle', compact('vehicle','locations','variants','vendors','colors','id'));
     
}




public function addCarColor(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255|unique:car_color,color'
    ]);
 
    $id = DB::table('car_color')->insertGetId([
        'color' => $validated['name'], 
    ]);

    return response()->json([
        'success' => true,
        'message' => 'Color Added Successfully',
        'id' => $id,
        'name' => $validated['name']  
    ]);
}

 
    public function deleteCarColor($id)
    {
        $manufacturer = DB::table('car_color')->find($id);

        if (!$manufacturer) {
            return response()->json([
                'message' => 'Color not found'
            ]);
        }

        DB::table('car_color')->where('id', $id)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Color deleted successfully'
        ]);
    }



public function assignVehicle(Request $request)
{ 
    $validatedData = $request->validate([ 
        'location_id' => 'required|exists:location,id',
        'vehicle_type' => 'required|in:commercial,private',
        'vehicle_party' => 'required|in:goridez,thirdparty',
        'gps' => 'required|in:yes,no',
        'model_year' => 'required|numeric|digits:4',
        'registration_date' => 'nullable|date', 
        'color' => 'required|exists:car_color,id',
        'number' => 'required|string|max:50|unique:vehicle_details,number',
        'regestration' => 'nullable|string|max:100', 
        'chasis_number' => 'nullable|string|max:100',
        'engine_number' => 'nullable|string|max:100',
        'rent_a_cab_scheme' => 'required|in:yes,no',
        'ac' => 'required|in:yes,no',
        'music_system' => 'required|in:yes,no',
        'sunroof' => 'required|in:yes,no',
        'status' => 'required|in:active,inactive', 
        'rc_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png,pdf|max:6048',
        'puc_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png,pdf|max:6048',
        'insaurence_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png,pdf|max:6048',
        'fitness_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png,pdf|max:6048',
        'allindiapermit_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png,pdf|max:6048',
    ]);
    
 
    $vehicleData = [ 
        'vehicle_id' => $request->vehicle_id,
        'vendor_id' => $request->vendor_id,
        'variant_id' => $request->variant_id,
        'location_id' => $request->location_id,
        'vehicle_type' => $request->vehicle_type,
        'vehicle_party' => $request->vehicle_party,
        'gps' => $request->gps,
        'model_year' => $request->model_year,
        'color_id' => $request->color,
        'number' => $request->number,
        'rent_a_cab_scheme' => $request->rent_a_cab_scheme,
        'ac' => $request->ac,
        'music_system' => $request->music_system,
        'sunroof' => $request->sunroof,
        'status' => $request->status, 
    ];
    
    
    if ($request->filled('registration_date')) {
        $vehicleData['registration_date'] = $request->registration_date;
    }
    
    if ($request->filled('regestration')) {
        $vehicleData['regestration'] = $request->regestration;
    }
    
    if ($request->filled('chasis_number')) {
        $vehicleData['chasis_number'] = $request->chasis_number;
    }
    
    if ($request->filled('engine_number')) {
        $vehicleData['engine_number'] = $request->engine_number;
    }
     
    $fileFields = ['rc_document', 'puc_document', 'insaurence_document', 'fitness_document', 'allindiapermit_document'];

foreach ($fileFields as $field) {
    if ($request->hasFile($field)) {
        $file = $request->file($field);
        $path = $file->store('documents/vehicle', 'public');
        $vehicleData[$field] = $path;
    }
}
     
    $vehicleId = DB::table('vehicle_details')->insertGetId($vehicleData); 
    $vehicle = DB::table('vehicle_details')->where('id', $vehicleId)->first(); 
    return response()->json([
        'success' => true,
        'message' => 'Vehicle assigned successfully!',
        'vehicle' => $vehicle
    ], 201);
}

public function vehicledetailsShow()
{ 
    $modelYears = DB::table('vehicle_details')
        ->select('model_year')
        ->distinct()
        ->orderBy('model_year', 'desc')
        ->get()
        ->pluck('model_year');
 
    $locations = DB::table('location')
        ->select('id', 'name')
        ->orderBy('name')
        ->get();

    return view('admin.listvehicledetails', [
        'modelYears' => $modelYears,
        'locations' => $locations
    ]);
}




public function getVehicleDetails(Request $request)
{
    $vehicles = DB::table('vehicle_details')
        ->select([
            'vehicle.name',
            'location.name as location_name',  
            'vehicle_details.id', 
            'vehicle_details.number',  
            'vehicle_details.model_year',   
            'vehicle_details.status',
        ])
        ->join('location', 'vehicle_details.location_id', '=', 'location.id')
        ->join('vehicle', 'vehicle_details.vehicle_id', '=', 'vehicle.id');

       if ($request->has('location_filter') && !empty($request->location_filter) && $request->location_filter !== 'all') {
        $vehicles->where('location.id', $request->location_filter);
    }

    // Apply model year filter if provided and not "All"
    if ($request->has('year_filter') && !empty($request->year_filter) && $request->year_filter !== 'all') {
        $vehicles->where('vehicle_details.model_year', $request->year_filter);
    }

    return DataTables::of($vehicles)
        ->editColumn('status', function($vehicle) {
            $color = $vehicle->status === 'active' ? 'bg-emerald-50 text-emerald-600 dark:bg-white/10 dark:text-white' : 'bg-red-50 text-red-600 dark:bg-white/10 dark:text-white';
            return '<span class="inline-flex items-center gap-x-1.5 py-1.5 px-3 rounded-full text-[10px] font-medium '.$color.'"> <i class="fa-duotone fa-circle-check fa-lg"></i> '.ucfirst($vehicle->status).'</span>';
        })
        ->addColumn('action', function($vehicle) {
            return '<div class="flex flex-col sm:inline-flex sm:flex-row rounded-lg gap-1">
                <a href="'.route('singlevehicle.edit.show',['id' => $vehicle->id]).'" class="hs-tooltip-toggle cursor-pointer py-3 px-3 inline-flex items-center gap-x-2 bg-blue-500 text-white rounded-lg">
                    <i class="fa-regular fa-pen-to-square"></i>
                    <span class="hs-tooltip-content hs-tooltip-shown:opacity-100 hs-tooltip-shown:visible opacity-0 transition-opacity font-Poppins inline-block absolute invisible z-10 py-1 px-2 bg-gray-900 text-[10px] font-medium text-white rounded-md shadow-2xs dark:bg-neutral-700" role="tooltip">
                        Edit Vehicle
                    </span>
                </a> 
                <button id="'.$vehicle->id.'" type="button" class="delete-singlevehicle-btn hs-tooltip-toggle cursor-pointer py-3 px-3 inline-flex items-center gap-x-2 bg-[#fd397a] text-white rounded-lg">
                    <i class="fa-regular fa-trash-can"></i>
                    <span class="hs-tooltip-content hs-tooltip-shown:opacity-100 hs-tooltip-shown:visible opacity-0 transition-opacity font-Poppins inline-block absolute invisible z-10 py-1 px-2 bg-gray-900 text-[10px] font-medium text-white rounded-md shadow-2xs dark:bg-neutral-700" role="tooltip">
                        Delete Vehicle
                    </span>
                </button> 
            </div>';
        })
        ->filterColumn('location_name', function($query, $keyword) {
            $query->where('location.name', 'like', "%{$keyword}%");
        })
        ->rawColumns(['status','action'])
        ->make(true);
}

public function editSingleVehicle($id)
{

      
        
        $locations = DB::table('location')
        ->orderBy('id', 'asc')
        ->get();


        $vehicle = DB::table('vehicle_details')->where('id',$id)->first(); 
        $variants = DB::table('variants')
        ->where('vehicle_id',$vehicle->vehicle_id)
        ->orderBy('id', 'asc')
        ->get();

         $vendors = DB::table('vendor') 
        ->orderBy('id', 'asc')
        ->get();

        $colors = DB::table('car_color') 
        ->orderBy('id', 'asc')
        ->get();


        $vehicledata = DB::table('vehicle_details') 
        ->where('id', $id)
        ->first();

       

    return view('admin.editsinglevehicle',compact('vehicledata','vehicle','locations','variants','vendors','colors','id'));
}

public function editSingleVehicleDetails(Request $request)
{
    try {
        DB::beginTransaction();

        $validatedData = $request->validate([
            'vehicle_id' => 'required|exists:vehicle_details,id', 
            'location_id' => 'required|exists:location,id',
            'vehicle_type' => 'required|in:commercial,private',
            'vehicle_party' => 'required|in:goridez,thirdparty',
            'gps' => 'required|in:yes,no',
            'model_year' => 'required|numeric|digits:4',
            'registration_date' => 'nullable|date', 
            'color' => 'required|exists:car_color,id',
            'number' => 'required|string|max:50|unique:vehicle_details,number,'.$request->vehicle_id,
            'regestration' => 'nullable|string|max:100', 
            'chasis_number' => 'nullable|string|max:100',
            'engine_number' => 'nullable|string|max:100',
            'rent_a_cab_scheme' => 'required|in:yes,no',
            'ac' => 'required|in:yes,no',
            'music_system' => 'required|in:yes,no',
            'sunroof' => 'required|in:yes,no',
            'status' => 'required|in:active,inactive', 
            'rc_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:6048',
            'puc_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:6048',
            'insaurence_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:6048',
            'fitness_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:6048',
            'allindiapermit_document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:6048',
        ]);

        $vehicleData = [ 
            'location_id' => $request->location_id,
            'vehicle_type' => $request->vehicle_type,
            'vehicle_party' => $request->vehicle_party,
            'gps' => $request->gps,
            'model_year' => $request->model_year,
            'color_id' => $request->color,
            'number' => $request->number,
            'rent_a_cab_scheme' => $request->rent_a_cab_scheme,
            'ac' => $request->ac,
            'music_system' => $request->music_system,
            'sunroof' => $request->sunroof,
            'status' => $request->status
        ];
         
        $optionalFields = [
            'registration_date',
            'regestration',
            'chasis_number',
            'engine_number'
        ];
        
        foreach ($optionalFields as $field) {
            if ($request->filled($field)) {
                $vehicleData[$field] = $request->$field;
            }
        }
         
        $fileFields = [
            'rc_document', 
            'puc_document', 
            'insaurence_document', 
            'fitness_document', 
            'allindiapermit_document'
        ];
        
        foreach ($fileFields as $field) {
            if ($request->hasFile($field)) {
                $file = $request->file($field);
                $path = $file->store('documents/vehicle', 'public');
                $vehicleData[$field] = $path; 
                
                $oldFile = DB::table('vehicle_details')
                    ->where('id', $request->vehicle_id)
                    ->value($field);
                    
                if ($oldFile && Storage::disk('public')->exists($oldFile)) {
                    Storage::disk('public')->delete($oldFile);
                } 
            }
        }
        
        $updated = DB::table('vehicle_details')
            ->where('id', $request->vehicle_id)
            ->update($vehicleData);
       
        $vehicle = DB::table('vehicle_details')
            ->where('id', $request->vehicle_id)
            ->first();
        
        DB::commit();
        
        return response()->json([
            'success' => true,
            'message' => 'Vehicle Details updated successfully!',
            'data' => $vehicle
        ], 200);

    } catch (\Illuminate\Validation\ValidationException $e) {
        DB::rollBack();
        return response()->json([
            'success' => false,
            'message' => 'Validation error',
            'errors' => $e->errors()
        ], 422);
        
    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error('Error updating vehicle details: ' . $e->getMessage());
        return response()->json([
            'success' => false,
            'message' => 'An error occurred while updating vehicle details',
            'error' => $e->getMessage()
        ], 500);
    }
}



public function deleteSingleVehicle($id)
{ 
    try {
        DB::beginTransaction();
 
        $deleted = DB::table('vehicle_details')
            ->where('id', $id)
            ->delete();

        if ($deleted) {
            DB::commit();
            return response()->json([
                'success' => true,
                'message' => 'Vehicle Deleted Successfully'
            ]);
        }

        DB::rollBack();
        return response()->json([
            'success' => false,
            'message' => 'Failed To Delete Vehicle'
        ], 500);

    } catch (\Exception $e) {
        DB::rollBack();
        return response()->json([
            'success' => false,
            'message' => 'An error occurred while deleting vehicle',
            'error' => $e->getMessage()
        ], 500);
    }
}

}
