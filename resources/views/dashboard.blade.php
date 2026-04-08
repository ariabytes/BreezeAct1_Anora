<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Laravel Hotel | Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h2 class="text-xl font-bold mb-4">Hotel Booking System</h2>

                    <div class="flex gap-4 flex-wrap">
                        <x-primary-button onclick="window.location='{{ route('rooms') }}'">
                            Rooms
                        </x-primary-button>

                        <x-primary-button onclick="window.location='{{ route('booking') }}'">
                            Book a Room
                        </x-primary-button>

                        <x-primary-button onclick="window.location='{{ route('booking.list') }}'">
                            Booking List
                        </x-primary-button>

                        <x-primary-button onclick="window.location='{{ route('guest') }}'">
                            Guests
                        </x-primary-button>

                        <x-primary-button onclick="window.location='{{ route('payment') }}'">
                            Payment
                        </x-primary-button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
