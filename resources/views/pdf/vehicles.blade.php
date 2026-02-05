<!DOCTYPE html>
<html>
<head>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Funnel+Display:wght@300..800&display=swap" rel="stylesheet">
    @vite('resources/css/app.css') 
</head>
<body>
    
                  <div class="overflow-x-auto">
                   <table class="w-full">
                    <thead class="bg-yellow-200 font-Funnel font-bold text-gray-800">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-start text-xs font-medium  uppercase">SL</th>
                                <th scope="col" class="px-6 py-3 text-start text-xs font-medium  uppercase">Location</th>
                                <th scope="col" class="px-6 py-3 text-start text-xs font-medium  uppercase">Vehicle</th> 
                                <th scope="col" class="px-6 py-3 text-start text-xs font-medium  uppercase">Number</th>
                                <th scope="col" class="px-6 py-3 text-start text-xs font-medium  uppercase">Model</th>
                                <th scope="col" class="px-6 py-3 text-start text-xs font-medium  uppercase">Fuel</th>
                                <th scope="col" class="px-6 py-3 text-start text-xs font-medium  uppercase">Transmission</th>
                                <th scope="col" class="px-6 py-3 text-start text-xs font-medium  uppercase">Rate/Day</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 font-VietanamPro">
                            @php
                                $i = 1;
                            @endphp
                            @foreach($vehicles as $vehicle)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800">{{$i}}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800">{{ $vehicle->location_name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium   text-gray-800">{{ $vehicle->vehicle_name }}</td>
                                
                                <td class=" px-6 py-4 whitespace-nowrap   text-sm font-medium text-gray-800">{{ $vehicle->number }}</td>
                                <td class="px-6 py-4 whitespace-nowrap  text-sm font-medium text-gray-800">{{ $vehicle->model_year }}</td>
                                <td class="px-6 py-4 whitespace-nowrap  text-sm font-medium text-gray-800">{{ ucfirst($vehicle->fuel_type) }}</td>
                                <td class="px-6 py-4 whitespace-nowrap  text-sm font-medium text-gray-800">{{ ucfirst($vehicle->transmission) }}</td>
                                <td class="px-6 py-4 whitespace-nowrap  text-sm font-medium text-gray-800">{{ $vehicle->rate }}</td>
                            </tr>
                            @php
                                $i++
                            @endphp
                            @endforeach
                        </tbody>
                    </table>
                </div>
          
</body>
</html>