<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Notifikasi
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">

                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold dark:text-gray-200">Semua Notifikasi</h3>
                    @if(auth()->user()->unreadNotifications->count() > 0)
                        <form action="{{ route('notifications.readAll') }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="text-sm bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600">
                                Tandai Semua Dibaca
                            </button>
                        </form>
                    @endif
                </div>

                @forelse($notifications as $notification)
                    <div class="border rounded p-4 mb-3 {{ $notification->read_at ? 'bg-gray-700 opacity-70 border-gray-600' : 'bg-blue-900 border-blue-700' }}">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-gray-100">{{ $notification->data['message'] }}</p>
                                <p class="text-xs text-gray-400 mt-1">
                                    {{ $notification->created_at->diffForHumans() }}
                                    @if($notification->read_at)
                                        · <span class="text-green-500">✓ Sudah dibaca</span>
                                    @else
                                        · <span class="text-blue-400 font-semibold">Belum dibaca</span>
                                    @endif
                                </p>
                            </div>
                            @if(!$notification->read_at)
                                <form action="{{ route('notifications.read', $notification->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="text-xs text-blue-400 hover:underline ml-4">
                                        Tandai Dibaca
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="text-gray-400 text-center py-8">Tidak ada notifikasi.</p>
                @endforelse

            </div>
        </div>
    </div>
</x-app-layout>