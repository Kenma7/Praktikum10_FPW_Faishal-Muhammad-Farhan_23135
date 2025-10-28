<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Product') }}
        </h2>
    </x-slot>

    <div class="container p-4 mx-auto">
        <div class="overflow-x-auto">

            @if (session('success'))
            <div class="mb-4 rounded-lg bg-green-50 p-4 text-green-500">
                {{ session('success') }}
            </div>
            @elseif(session('error'))
            <div class="mb-4 rounded-lg bg-red-50 p-4 text-red-500">
                {{ session('error') }}
            </div>
            @endif

            <form method="GET" action="{{ route('product-index') }}" class="mb-4 flex items-center">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari produk..."
                    class="w-1/4 rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">

                <select name="unit"
                    class="rounded-lg border border-gray-300 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-green-500">
                    <option value="">Semua Type</option>
                    @foreach($types as $t)
                    <option value="{{  $t }}" {{  request('unit') == $t ? 'selected' : '' }}>
                        {{ $t }}
                    </option>
                    @endforeach
                </select>

                <button type="submit"
                    class="ml-2 rounded-lg bg-green-500 px-4 py-2 text-white shadow-lg hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-500">Cari</button>
            </form>

            <a href="{{ route('product-create')}}">
                <button
                    class="px-6 py-4 text-white bg-green-500 border-green-500 rounded-lg shadow-lg hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-500">
                    Add product data
                </button>
            </a>

            <table class="min-w-full border border-collapse border-gray-200">
                <thead>
                    <tr class="bg-gray-100">
                        @php
                        // Helper function untuk membalik arah sorting
                        function sortLink($column, $label, $sortBy, $order) {
                        $newOrder = ($sortBy === $column && $order === 'asc') ? 'desc' : 'asc';
                        $arrow = '';
                        if ($sortBy === $column) {
                        $arrow = $order === 'asc' ? '↑' : '↓';
                        }
                        $query = request()->all();
                        $query['sort_by'] = $column;
                        $query['order'] = $newOrder;
                        $url = route('product-index', $query);
                        return "<a href='{$url}' class='hover:underline'>{$label} {$arrow}</a>";
                        }
                        @endphp

                        <th class="px-4 py-2 text-left border-gray-200">ID</th>
                        <th class="px-4 py-2 text-left border-gray-200">Product Name</th>
                        <th class="px-4 py-2 text-left border-gray-200">{!! sortLink('unit', 'Unit', $sortBy, $order)
                            !!}</th>
                        <th class="px-4 py-2 text-left border-gray-200">{!! sortLink('type', 'Type', $sortBy, $order)
                            !!}</th>
                        <th class="px-4 py-2 text-left border-gray-200">{!! sortLink('information', 'Information',
                            $sortBy, $order) !!}</th>
                        <th class="px-4 py-2 text-left border-gray-200">{!! sortLink('qty', 'Qty', $sortBy, $order) !!}
                        </th>
                        <th class="px-4 py-2 text-left border-gray-200">{!! sortLink('producer', 'Producer', $sortBy,
                            $order) !!}</th>
                        <th class="px-4 py-2 text-left border-gray-200">Aksi</th>
                    </tr>
                </thead>


                <tbody>
                    @forelse ($data as $item)
                    <tr class="bg-white">
                        <td class="px-4 py-2 border border-gray-200">{{$item->id }}</td>
                        <td class="border border-gray-200 px4 py-2 hover:text-blue-500 hover:underline">
                            <a href="{{ route('product-detail', $item->id)}}">
                                {{ $item->product_name }}
                            </a>
                        </td>
                        <td class="px-4 py-2 border border-gray-200">{{$item->unit }}</td>
                        <td class="px-4 py-2 border border-gray-200">{{$item->type }}</td>
                        <td class="px-4 py-2 border border-gray-200">{{$item->information }}</td>
                        <td class="px-4 py-2 border border-gray-200">{{$item->qty }}</td>
                        <td class="px-4 py-2 border border-gray-200">{{$item->producer }}</td>
                        <td class="px-4 py-2 border border-gray-200">
                            <a href="{{ route('product-edit', $item->id) }}"
                                class="px-2 text-blue-600 hover:text-blue-800">Edit</a>
                            <button class="px-2 text-red-600 hover:text-red-800"
                                onclick="confirmDelete('{{ route('product-delete', $item->id) }}')">Hapus</button>
                        </td>
                    </tr>
                    @empty<p class="mb-4 text-center text-2xl font-bold text-red-600">No Products found</p>
                    @endforelse
                    <!-- Tambahkan baris lainnya sesuai kebutuhan -->
                </tbody>
            </table>

            {{-- -Pagination --}}
            <div class="mt-4">
                {{-- $data->links() --}}
                {{ $data->appends(['search' => request('search')])->links() }}
            </div>
        </div>
    </div>
    <script>
        function confirmDelete(deleteUrl) {
            if (confirm('Apakah Anda yakin ingin menghapus data ini ? ')) {
                // Jika user mengonfirmasi, kita dapat membuat form dan mengirimkan permintaan delete
                let form = document.createElement('form');
                form.method = 'POST';
                form.action = deleteUrl;

                // Tambahkan CSRF token
                let csrfInput = document.createElement('input');
                csrfInput.type = 'hidden';
                csrfInput.name = '_token';
                csrfInput.value = '{{ csrf_token() }}';
                form.appendChild(csrfInput);

                // Tambahkan method spoofing untuk DELETE (karenaHTML form hanya mendukung GET dan POST) 
                let methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                methodInput.value = 'DELETE';
                form.appendChild(methodInput);

                // Tambahkan form ke body dan submit
                document.body.appendChild(form);
                form.submit();
            }
        }
    </script>

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                confirmButtonText: 'OK'
            }).then(() => {
                window.location.href = "{{ route('product-index') }}";
            });
            @elseif(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                text: "{{ session('error') }}",
                confirmButtonText: 'OK'
            }).then(() => {
                window.location.href = "{{ route('product-index') }}";
            });
            @endif
        });
    </script>




</x-app-layout>