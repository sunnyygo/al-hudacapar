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
            @forelse ($pemasukan as $p)
                <tr class="border-b dark:border-gray-700">
                    <td class="px-3 py-2">{{ \Carbon\Carbon::parse($p->tanggal)->format('d M Y') }}</td>
                    <td class="px-3 py-2">Rp{{ number_format($p->jumlah, 0, ',', '.') }}</td>
                    <td class="px-3 py-2">{{ $p->keterangan }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="px-3 py-3 text-center text-gray-500 dark:text-gray-400">
                        Belum ada pemasukan.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Ringkasan Total Pemasukan -->
    <div class="mt-4 p-3 bg-nu-green dark:bg-green-900 text-white dark:text-green-100 rounded-sm font-semibold">
        Total Pemasukan: 
        Rp{{ number_format($pemasukan->sum('jumlah'), 0, ',', '.') }}
    </div>

    <div class="mt-4">
        {{ $pengeluaran->links('vendor.pagination.tailwind') }}
    </div>
</div>
