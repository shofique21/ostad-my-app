<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200">
                {{ __('Addresses') }}
            </h2>

            <a href="{{ route('addresses.create') }}"
               class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg shadow hover:bg-blue-700 transition">
                + Add Address
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 shadow-lg rounded-2xl overflow-hidden">

                <div class="overflow-x-auto">
                    <table class="min-w-full text-sm text-left">
                        <thead class="bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 uppercase text-xs">
                            <tr>
                                <th class="px-6 py-4">Street</th>
                                <th class="px-6 py-4">City</th>
                                <th class="px-6 py-4">State</th>
                                <th class="px-6 py-4">Postal</th>
                                <th class="px-6 py-4">Country</th>
                                <th class="px-6 py-4 text-right">Actions</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y dark:divide-gray-700">
                            @forelse($addresses as $address)
                                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                    
                                    <td class="px-6 py-4 font-medium text-gray-900 dark:text-gray-100">
                                        {{ $address->street }}
                                    </td>

                                    <td class="px-6 py-4">{{ $address->city }}</td>
                                    <td class="px-6 py-4">{{ $address->state }}</td>
                                    <td class="px-6 py-4">{{ $address->postal_code }}</td>

                                    <td class="px-6 py-4">
                                        <span class="px-2 py-1 text-xs font-semibold bg-green-100 text-green-700 rounded-full">
                                            {{ $address->country }}
                                        </span>
                                    </td>

                                    <td class="px-6 py-4 text-right space-x-2">

                                        <a href="{{ route('addresses.edit', $address->id) }}"
                                           class="inline-flex items-center px-3 py-1.5 text-xs font-medium bg-yellow-400 text-white rounded-md hover:bg-yellow-500">
                                            Edit
                                        </a>

                                        <form action="{{ route('addresses.destroy', $address->id) }}"
                                              method="POST"
                                              class="inline-block"
                                              onsubmit="return confirm('Are you sure?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="px-3 py-1.5 text-xs font-medium bg-red-500 text-white rounded-md hover:bg-red-600">
                                                Delete
                                            </button>
                                        </form>

                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-10 text-gray-500">
                                        <div class="flex flex-col items-center space-y-2">
                                            <span>No addresses found</span>
                                            <a href="{{ route('addresses.create') }}"
                                               class="text-blue-600 hover:underline text-sm">
                                                Add your first address
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>