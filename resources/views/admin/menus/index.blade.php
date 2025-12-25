<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Manajemen Menu') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-slate-900">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if (session('success'))
                <div class="bg-green-500 text-white p-4 rounded-lg mb-6 shadow-md">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-slate-800 overflow-hidden shadow-xl sm:rounded-xl p-6">
                
                <div class="flex justify-end mb-6">
                    <a href="{{ route('admin.menus.create') }}" class="px-4 py-2 bg-pink-700 text-white font-semibold rounded-lg shadow-md hover:bg-pink-800 transition duration-300">
                        {{ __('TAMBAH MENU BARU') }}
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-700">
                        <thead>
                            <tr>
                                {{-- 1. Tambah Header Gambar --}}
                                <th class="px-6 py-3 text-left text-xs font-medium text-pink-100 uppercase tracking-wider bg-slate-900">
                                    GAMBAR
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-pink-100 uppercase tracking-wider bg-slate-900">
                                    NAMA
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-pink-100 uppercase tracking-wider bg-slate-900">
                                    DESKRIPSI
                                </th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-pink-100 uppercase tracking-wider bg-slate-900">
                                    HARGA
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-pink-100 uppercase tracking-wider bg-slate-900">
                                    AKSI
                                </th>
                            </tr>
                        </thead>
                        
                        <tbody class="divide-y divide-slate-700">
                            @forelse ($menus as $menu)
                                <tr class="bg-slate-800 hover:bg-slate-700 transition duration-150">
                                    {{-- 2. Tambah Baris Gambar --}}
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        @if($menu->image)
                                            <img src="{{ asset('storage/' . $menu->image) }}" alt="{{ $menu->name }}" class="w-16 h-16 object-cover rounded-lg border border-slate-700 shadow-sm">
                                        @else
                                            <div class="w-16 h-16 bg-slate-900 rounded-lg flex items-center justify-center border border-slate-700">
                                                <span class="text-[10px] text-slate-500">No Image</span>
                                            </div>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-white">
                                        {{ $menu->name }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-pink-200">
                                        {{ Str::limit($menu->description, 50) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-green-400">
                                        Rp {{ number_format($menu->price, 0, ',', '.') }}
                                    </td>
                                    
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <a href="{{ route('admin.menus.edit', $menu) }}" class="text-blue-400 hover:text-blue-300 transition duration-150 mr-3">
                                            Edit
                                        </a>
                                        
                                        <form action="{{ route('admin.menus.destroy', $menu) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus menu ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-400 hover:text-red-300 transition duration-150">
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    {{-- Colspan diubah ke 5 karena kolom bertambah --}}
                                    <td colspan="5" class="px-6 py-10 text-center text-lg text-pink-400">
                                        Belum ada menu yang ditambahkan.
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