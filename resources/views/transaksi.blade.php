@extends('layout.main')
@section('container')

<div class="relative overflow-x-auto shadow-md sm:rounded-lg">
    <table class="w-full text-sm text-left rtl:text-right text-gray-500 dark:text-gray-400">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
            <tr>
                <th scope="col" class="px-6 py-3">
                    Product name
                </th>
                <th scope="col" class="px-6 py-3">
                    Color
                </th>
                <th scope="col" class="px-6 py-3">
                    Category
                </th>
                <th scope="col" class="px-6 py-3">
                    Price
                </th>
                <th scope="col" class="px-6 py-3">
                    Action
                </th>
            </tr>
        </thead>
        <tbody>
            {{-- @foreach ($transaction as $data) --}}
            @if ($data)
            <tr class="odd:bg-white odd:dark:bg-gray-900 even:bg-gray-50 even:dark:bg-gray-800 border-b dark:border-gray-700 border-gray-200">
                <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                    {{ $data->order_id }}
                </th>
                <td class="px-6 py-4">
                    {{ $data->user_id }}
                </td>
                <td class="px-6 py-4">
                    @if ($data->payment_status == "pending")
                        <p class="text-red-900">pending</p>
                    @else
                        <p class="text-green-900">success</p>
                    @endif
                    {{-- {{ $data->payment_status }} --}}
                </td>
                <td class="px-6 py-4">
                    {{ number_format($data->amount, 0, ',', '.') }}
                </td>
                <td class="px-6 py-4">
                    <a href=" https://wa.me/62856934404236?text=Orderan%20dari%20id%20orderan:%20{{ $data->order_id }}%20id%20game:%20{{ $data->user_id }}%20server:%20{{ $data->server_id }}%20No%20Whatsapp:%20{{ $data->whatsapp }}"><button class="focus:outline-none text-white bg-green-700 hover:bg-green-800 focus:ring-4 focus:ring-green-300 font-medium rounded-lg text-sm px-5 py-2.5 me-2 mb-2 dark:bg-green-600 dark:hover:bg-green-700 dark:focus:ring-green-800">Hubungi</button></a>
                </td>
            </tr>
            @else
            <tr class="odd:bg-white odd:dark:bg-gray-900 even:bg-gray-50 even:dark:bg-gray-800 border-b dark:border-gray-700 border-gray-200">
            </tr>
            @endif
        </tbody>
    </table>
</div>

@endsection