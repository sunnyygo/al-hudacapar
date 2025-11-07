<div class="overflow-x-auto w-full">
    <table class="min-w-full table-auto text-sm text-left text-gray-700 dark:text-gray-200">
        <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
            <tr>
                <th scope="col" class="p-3">Tanggal</th>
                <th scope="col" class="p-3">Jumlah</th>
                <th scope="col" class="p-3">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pengeluaran as $k)
                <tr class="border-b dark:border-gray-700">
                    <td class="px-3 py-2">{{ \Carbon\Carbon::parse($k->tanggal)->format('d M Y') }}</td>
                    <td class="px-3 py-2">Rp{{ number_format($k->jumlah, 0, ',', '.') }}</td>
                    <td class="px-3 py-2">{{ $k->keterangan }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="px-3 py-3 text-center text-gray-500 dark:text-gray-400">
                        Belum ada pengeluaran.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Ringkasan Total Pengeluaran -->
    <div class="mt-4 p-3 bg-red-900 dark:bg-red-900 text-white dark:text-red-100 rounded-sm font-semibold">
        Total Pengeluaran: 
        Rp{{ number_format($pengeluaran->sum('jumlah'), 0, ',', '.') }}
    </div>

    <div class="mt-4">
        {{ $pengeluaran->links('vendor.pagination.tailwind') }}
    </div>
</div>
