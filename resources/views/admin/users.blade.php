<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Gestione Utenti
            </h2>
            <a href="{{ route('user.schedule') }}" class="text-sm text-blue-600 hover:text-blue-800 underline">
                Mostra Tabella Utente
            </a>
        </div>
    </x-slot>

    <div class="py-8 max-w-4xl mx-auto sm:px-6 lg:px-8">
        @if(session('success'))
            <div class="mb-4 p-4 bg-green-100 text-green-800 rounded" role="alert">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 p-4 bg-red-100 text-red-800 rounded" role="alert">
                {{ session('error') }}
            </div>
        @endif

        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
            <table class="min-w-full">
                <thead>
                    <tr class="border-b bg-gray-100">
                        <th class="text-left py-2 px-3">Nome</th>
                        <th class="text-left py-2 px-3">Email</th>
                        <th class="text-left py-2 px-3">Ruolo</th>
                        <th class="text-left py-2 px-3">Azione</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $user)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="py-2 px-3">{{ $user->name }}</td>
                            <td class="py-2 px-3">{{ $user->email }}</td>
                            <td class="py-2 px-3">
                                {{ $user->is_admin ? 'Admin ✅' : 'Utente' }}
                            </td>
                            <td class="py-2 px-3 space-y-2">
                                {{-- Toggle Admin --}}
                                <form method="POST" action="{{ route('admin.toggleAdmin', $user) }}">
                                    @csrf
                                    <button type="submit"
                                        class="{{ $user->is_admin ? 'bg-red-500 hover:bg-red-600 text-black' : 'bg-blue-500 hover:bg-blue-600 text-black' }} px-3 py-1 rounded w-full">
                                        {{ $user->is_admin ? 'Rimuovi Admin' : 'Rendi Admin' }}
                                    </button>
                                </form>

                                {{-- Elimina account --}}
                                <form method="POST" action="{{ route('admin.destroy', $user) }}" onsubmit="return confirm('Sei sicuro di voler eliminare questo utente?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                        class="bg-gray-200 hover:bg-gray-300 text-red-600 px-3 py-1 rounded w-full">
                                        Elimina
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>
