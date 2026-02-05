<!doctype html>
<html>
  <head>
     <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">
     <link href="https://fonts.googleapis.com/css2?family=Funnel+Display:wght@300..800&display=swap" rel="stylesheet">
     @vite('resources/css/app.css') 
  </head>
<body class="bg-gray-50 p-6">
    <div class="max-w-2xl mx-auto bg-white rounded-lg shadow-sm border">
        <!-- Header -->
        <div class="border-b p-8">
            <div class="flex justify-between items-start">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">GORIDEZ</h1>
                    <p class="text-gray-600 text-xs font-VietanamPro">Car Rental Service In Guwahati</p>
                </div>
                <div class="text-right">
                    <h2 class="text-xl font-semibold text-gray-900 font-VietanamPro">Invoice</h2>
                    <p class="text-gray-600 font-VietanamPro">#{{ $booking['booking_pnr'] }}</p> 
                    <p class="text-gray-600 font-VietanamPro">{{ $booking_date }}</p> 
                </div>
            </div>
        </div>

        <!-- Bill To -->
        <div class="p-8 border-b font-VietanamPro">
            <div class="grid grid-cols-2 gap-8">
                <div>
                    <h3 class="text-sm font-medium text-gray-500 mb-2">BILL TO</h3>
                    <p class="font-medium text-gray-900">{{ $user['first_name'] }} {{ $user['last_name'] }}</p> 
                    <p class="text-gray-600">{{ $user['email'] }}</p>
                    <p class="text-gray-600">+{{ $booking['phone_code'] }} {{ $booking['phone'] }}</p>
                </div>
                <div>
                    <h3 class="text-sm font-medium text-gray-500 mb-2">SERVICE</h3>
                    <p class="text-gray-900">Vehicle Booking</p> 
                    <p class="text-gray-600">{{ $formatted_start_trip }} - {{ $formatted_end_trip }}</p>
                </div>
            </div>
        </div>

        <!-- Items -->
        <div class="p-8 font-VietanamPro">
            <table class="w-full">
                <thead>
                    <tr class="border-b">
                        <th class="text-left py-2 text-sm font-medium text-gray-500">DESCRIPTION</th>
                        <th class="text-right py-2 text-sm font-medium text-gray-500">AMOUNT</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    <tr>
                        <td class="py-3 text-gray-900">Vehicle Booking - {{ $booking['booking_pnr'] }}</td>
                        <td class="py-3 text-right text-gray-900">{{ $formatted_amount }}</td>
                    </tr>
                    <tr>
                        <td class="py-3 text-gray-900">Order ID: {{ $order_id }}</td>
                        <td class="py-3 text-right text-gray-900">-</td>
                    </tr>
                </tbody>
            </table>

            <!-- Totals -->
            <div class="mt-8 space-y-2 font-VietanamPro">
                <div class="flex justify-between py-1">
                    <span class="text-gray-600">Subtotal</span>
                    <span class="text-gray-900">{{ $formatted_amount }}</span>
                </div>
                <div class="flex justify-between py-3 border-t font-semibold text-lg">
                    <span class="text-gray-900">Total</span>
                    <span class="text-gray-900">{{ $formatted_amount }}</span>
                </div>
            </div>

            <!-- Payment Status -->
            <div class="mt-8 p-4 bg-green-50 rounded-lg font-VietanamPro">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-2 h-2 bg-green-500 rounded-full mr-3"></div>
                        <span class="text-green-800 font-medium">Paid</span>
                    </div>
                    <span class="text-green-700">Online Payment</span>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="border-t p-8 text-center text-sm text-gray-500 font-VietanamPro">
            <p class="flex items-center justify-center"><svg class="size-4" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path d="M2 9.1371C2 14 6.01943 16.5914 8.96173 18.9109C10 19.7294 11 20.5 12 20.5C13 20.5 14 19.7294 15.0383 18.9109C17.9806 16.5914 22 14 22 9.1371C22 4.27416 16.4998 0.825464 12 5.50063C7.50016 0.825464 2 4.27416 2 9.1371Z" fill="#ff1a3c"></path> </g></svg> Thank you for choosing Goridez!</p>
            <p class="mt-2">info@goridez.com • +91 8761080440</p>
        </div>
    </div>
</body>
</html>