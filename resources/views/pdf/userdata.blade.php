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
                    <thead class="bg-violet-200 font-Funnel font-bold text-violet-800">
                <tr>
                    <th class="px-6 py-3 text-start text-xs font-medium  uppercase">SL</th>
                    <th class="px-6 py-3 text-start text-xs font-medium  uppercase">Name</th>
                    <th class="px-6 py-3 text-start text-xs font-medium  uppercase">Email</th>
                    <th class="px-6 py-3 text-start text-xs font-medium  uppercase">Phone</th>
                    <th class="px-6 py-3 text-start text-xs font-medium  uppercase">Status</th>
                    <th class="px-6 py-3 text-start text-xs font-medium  uppercase">Document</th>
                    <th class="px-6 py-3 text-start text-xs font-medium  uppercase">Joined</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 font-VietnamPro">
                @foreach($users as $key => $user)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800">{{ (int)$key + (int)1 }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800">{{ $user->first_name }} {{ $user->last_name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800">{{ $user->email }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800">
                      {{ $user->phone != NULL ? $user->phone : '-' }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800">
                        <span class="rounded-xl px-3 py-1 text-xs {{ $user->status == 'active' ? ' text-green-500' : 'bg-rose-100 text-rose-500' }}">
                            {{ ucfirst($user->status) }}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800">
                        @if($user->doc_status == 'pending')
                            <span class="rounded-xl px-2 py-0.5 text-xs bg-amber-100 text-amber-500">
                                {{ ucfirst($user->doc_status) }}
                            </span>
                           @elseif($user->doc_status == 'verified')
                            <span class="rounded-xl px-3 py-1 text-xs bg-emerald-100 text-emerald-500"> {{ ucfirst($user->doc_status) }}</span>
                            @elseif($user->doc_status == 'denied')
                            <span class="rounded-xl px-3 py-1 text-xs bg-rose-100 text-rose-500"> {{ ucfirst($user->doc_status) }}</span>
                            @else
                            <span class="rounded-xl px-3 py-1 text-xs bg-gray-100 text-gray-500">N/A</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-800">{{ date('M d, Y', strtotime($user->created_at)) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>
</html>