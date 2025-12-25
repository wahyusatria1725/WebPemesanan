<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-white leading-tight">
            {{ __('Detail Pesanan #') . $order->id }}
        </h2>
    </x-slot>

    <div class="py-12 bg-slate-900 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-slate-800 overflow-hidden shadow-xl sm:rounded-xl p-6 text-white border border-slate-700">
                
                {{-- Baris Navigasi & Tombol di Layar --}}
                <div class="flex justify-between items-center mb-6 no-print">
                    <h3 class="text-xl font-bold text-pink-200">Informasi Pesanan</h3>
                    <div class="flex gap-2">
                        <a href="{{ route('admin.orders.index') }}" class="px-4 py-2 bg-slate-700 text-white rounded-lg hover:bg-slate-600 transition text-sm font-semibold">
                            Kembali
                        </a>
                        <button onclick="openReceipt()" class="px-4 py-2 bg-pink-700 text-white rounded-lg hover:bg-pink-800 transition flex items-center text-sm font-semibold">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
                                <path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"/>
                            </svg>
                            Lihat Struk
                        </button>
                    </div>
                </div>

                {{-- Grid Informasi Detail di Layar --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm mb-8 border-b border-slate-700 pb-6">
                    <p><span class="text-slate-400">Nama Pelanggan:</span> <span class="font-semibold">{{ $order->user->name ?? 'Guest' }}</span></p>
                    <p><span class="text-slate-400">Email:</span> <span class="font-semibold">{{ $order->user->email ?? '-' }}</span></p>
                    <p><span class="text-slate-400">Nomor Meja:</span> <span class="font-semibold">{{ $order->table_number ?? 'Take Away' }}</span></p>
                    <p><span class="text-slate-400">Waktu Transaksi:</span> <span class="font-semibold">{{ $order->created_at->format('d M Y H:i') }}</span></p>
                    <p>
                        <span class="text-slate-400">Status Pesanan:</span> 
                        <span class="px-2 py-0.5 bg-pink-900/50 text-pink-200 rounded text-xs border border-pink-700">
                            {{ ucfirst($order->status) }}
                        </span>
                    </p>
                </div>

                {{-- Tabel Item di Layar --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-700">
                        <thead class="bg-slate-900/50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-pink-100 uppercase tracking-wider">Menu</th>
                                <th class="px-6 py-3 text-center text-xs font-medium text-pink-100 uppercase tracking-wider">Qty</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-pink-100 uppercase tracking-wider">Harga Satuan</th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-pink-100 uppercase tracking-wider">Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-700">
                            @foreach ($order->orderItems as $item)
                                <tr class="hover:bg-slate-700/50 transition">
                                    <td class="px-6 py-4 text-sm font-medium">{{ $item->menu->name ?? 'Menu Dihapus' }}</td>
                                    <td class="px-6 py-4 text-sm text-center">{{ $item->quantity }}</td>
                                    <td class="px-6 py-4 text-sm text-right">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                    <td class="px-6 py-4 text-sm text-right font-bold text-green-400">
                                        Rp {{ number_format($item->quantity * $item->price, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @endforeach
                            <tr class="bg-slate-900/30">
                                <td colspan="3" class="px-6 py-4 text-right font-bold text-white uppercase tracking-widest text-xs">Total Pembayaran</td>
                                <td class="px-6 py-4 text-right font-black text-lg text-pink-400">
                                    Rp {{ number_format($order->total_price, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- MODAL STRUK (Thermal Style) --}}
    <div id="receiptModal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-black bg-opacity-90 flex items-center justify-center p-4">
        <div class="bg-white text-black p-8 w-full max-w-[380px] font-mono shadow-2xl relative">
            
            {{-- Header Struk --}}
            <div class="text-center border-b border-dashed border-gray-400 pb-4 mb-4">
                <h2 class="text-xl font-bold uppercase tracking-tighter">CAFE LARAVEL</h2>
                <p class="text-[10px]">Jl. Raya Digital No. 10, Semarang</p>
                <p class="text-[10px]">Telp: 0812-3456-7890</p>
            </div>

            {{-- Info Transaksi --}}
            <div class="text-[11px] space-y-1 mb-4">
                <div class="flex justify-between">
                    <span>No: #{{ $order->id }}</span>
                    <span>{{ $order->created_at->format('d/m/y H:i') }}</span>
                </div>
                <div class="flex justify-between">
                    <span>Meja: {{ $order->table_number ?? '-' }}</span>
                    <span>Kasir: Admin</span>
                </div>
                
                {{-- Detail Pelanggan (Email Ditambahkan) --}}
                <div class="mt-2 border-t border-dashed border-gray-300 pt-2 uppercase">
                    <div class="flex justify-between font-bold">
                        <span>Nama:</span>
                        <span class="truncate ml-2 text-right">{{ $order->user->name ?? 'N/A' }}</span>
                    </div>
                </div>
            </div>

            {{-- Daftar Menu --}}
            <div class="text-[11px] border-b border-dashed border-gray-400 pb-4 mb-4">
                <div class="flex justify-between font-bold border-b border-gray-100 mb-2 pb-1">
                    <span>ITEM</span>
                    <span>SUBTOTAL</span>
                </div>
                @foreach ($order->orderItems as $item)
                    <div class="mb-3">
                        <div class="flex justify-between font-semibold">
                            <span class="w-2/3 leading-tight">{{ $item->menu->name ?? 'Menu' }}</span>
                            <span class="w-1/3 text-right">Rp {{ number_format($item->quantity * $item->price, 0, ',', '.') }}</span>
                        </div>
                        <div class="text-[10px] text-gray-500">{{ $item->quantity }} x Rp {{ number_format($item->price, 0, ',', '.') }}</div>
                    </div>
                @endforeach
            </div>

            {{-- Total Pembayaran --}}
            <div class="space-y-1">
                <div class="flex justify-between text-xs">
                    <span>SUBTOTAL</span>
                    <span>Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                </div>
                <div class="flex justify-between border-t border-black pt-2 mt-2 text-lg font-black">
                    <span>TOTAL</span>
                    <span>Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
                </div>
            </div>

            {{-- Footer Struk --}}
            <div class="text-center mt-10 text-[10px] uppercase tracking-widest leading-relaxed">
                <p>*** Terima Kasih ***</p>
                <p>Atas Kunjungan Anda</p>
                <p class="mt-2 font-bold">{{ date('Y-m-d H:i:s') }}</p>
            </div>

            {{-- Tombol Aksi Modal --}}
            <div class="mt-8 flex gap-2 no-print-btn">
                <button onclick="closeReceipt()" class="w-full bg-gray-100 hover:bg-gray-200 text-gray-800 py-3 text-xs font-bold rounded transition">
                    TUTUP
                </button>
                <button onclick="window.print()" class="w-full bg-pink-700 hover:bg-pink-800 text-white py-3 text-xs font-bold rounded shadow-lg transition">
                    PRINT STRUK
                </button>
            </div>
        </div>
    </div>

    {{-- Script Kontrol Modal --}}
    <script>
        function openReceipt() {
            const modal = document.getElementById('receiptModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden'; // Lock scroll
        }

        function closeReceipt() {
            const modal = document.getElementById('receiptModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = 'auto'; // Unlock scroll
        }
    </script>

    {{-- CSS Khusus Print --}}
    <style>
        @media print {
            /* Sembunyikan elemen background */
            body * {
                visibility: hidden;
            }
            /* Tampilkan hanya area modal struk */
            #receiptModal, #receiptModal * {
                visibility: visible;
            }
            #receiptModal {
                position: fixed;
                left: 0;
                top: 0;
                width: 100%;
                height: 100%;
                background: white !important;
                display: flex !important;
                justify-content: center !important;
                align-items: start !important;
                padding: 0 !important;
                margin: 0 !important;
            }
            #receiptModal > div {
                box-shadow: none !important;
                border: none !important;
                width: 100% !important;
                max-width: 100% !important;
                padding: 10px !important;
            }
            /* Sembunyikan tombol tutup/print saat proses print */
            .no-print-btn {
                display: none !important;
            }
            /* Menghilangkan header/footer URL dari browser */
            @page {
                margin: 0;
            }
        }
    </style>
</x-app-layout>