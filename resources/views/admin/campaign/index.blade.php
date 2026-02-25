@extends('layouts.app')

@section('title', 'Campaign - Admin')

@section('content')
<main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-300">
    <div class="container mx-auto px-6 py-8">

        <div class="flex items-center">
            <button class="text-white focus:outline-none bg-gray-600 px-4 py-2 shadow-sm rounded-md">
                <a href="{{ route('admin.campaign.create') }}">TAMBAH</a>
            </button>

            <div class="relative mx-4">
                <span class="absolute inset-y-0 left-0 pl-3 flex items-center">
                    <svg class="h-5 w-5 text-gray-500" viewBox="0 0 24 24" fill="none">
                        <path
                            d="M21 21L15 15M17 10C17 13.866 13.866 17 10 17C6.13401 17 3 13.866 3 10C3 6.13401 6.13401 3 10 3C13.866 3 17 6.13401 17 10Z"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                    </svg>
                </span>
                <form action="{{ route('admin.campaign.index') }}" method="GET">
                    <input class="form-input w-full rounded-lg pl-10 pr-4" type="text" name="q"
                        value="{{ request()->query('q') }}" placeholder="Search">
                </form>
            </div>
        </div>

        <div class="flex flex-col py-4">
            <div class="overflow-x-auto">
                <table class="min-w-full table-auto">
                    <thead>
                        <tr class="bg-gray-600 w-full text-white uppercase text-md leading-normal">
                            <th class="py-3 px-6 text-left whitespace-nowrap">Title</th>
                            <th class="py-3 px-6 text-left whitespace-nowrap">Kategori</th>
                            <th class="py-3 px-6">Foto</th>
                            <th class="py-3 px-6 text-left whitespace-nowrap">Target Donasi</th>
                            <th class="py-3 px-6 text-left whitespace-nowrap">Tanggal Berakhir</th>
                            <th class="py-3 px-6 text-center whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-gray-600 text-gray-800 text-md">
                        @forelse($campaigns as $campaign)
                        <tr class="border-b border-gray-200 bg-white hover:bg-gray-100">
                            <td class="py-3 px-6 text-left whitespace-nowrap">
                                {{ $campaign->title }}
                            </td>
                            <td class="py-3 px-6 text-left whitespace-nowrap">
                                {{ $campaign->category->name }}
                            </td>
                            <td class="py-3">
                                <a href="{{ $campaign->image }}" target="_blank" rel="noopener noreferrer">
                                    <img src="{{ $campaign->image }}" class="h-30 w-90 object-cover">
                                </a>
                            </td>
                            <td class="py-3 px-6 text-left whitespace-nowrap">
                                {{ moneyFormat($campaign->target_donation) }}
                            </td>
                            <td class="py-3 px-6 text-left whitespace-nowrap">
                                {{ date("d-m-Y", strtotime($campaign->max_date)) }}
                            </td>
                            <td class="py-3 px-6 text-center whitespace-nowrap">
                                <div class="flex item-center justify-center">
                                    <a href="{{ route('admin.campaign.edit', $campaign->id) }}"
                                        class="bg-indigo-600 px-4 py-2 rounded shadow-sm text-xs text-white focus:outline-none mr-2">EDIT</a>
                                    <button onClick="destroy(this.id)" id="{{ $campaign->id }}"
                                        class="bg-red-600 px-4 py-2 rounded shadow-sm text-xs text-white focus:outline-none">HAPUS</button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td class="bg-red-500 text-white text-center p-3 rounded-sm shadow-md" colspan="5">
                                Data Belum Tersedia!
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                @if ($campaigns->hasPages())
                <div class="bg-white p-3">
                    {{ $campaigns->links('vendor.pagination.tailwind') }}
                </div>
                @endif
            </div>
        </div>

    </div>
</main>
<script>
    //ajax delete
    function destroy(id) {
        var id = id;
        var token = $("meta[name='csrf-token']").attr("content");

        Swal.fire({
            title: 'APAKAH KAMU YAKIN ?',
            text: "INGIN MENGHAPUS DATA INI!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            cancelButtonText: 'BATAL',
            confirmButtonText: 'YA, HAPUS!',
        }).then((result) => {
            if (result.isConfirmed) {
                //ajax delete
                jQuery.ajax({
                    url: `/admin/campaign/${id}`,
                    data: {
                        "id": id,
                        "_token": token
                    },
                    type: 'DELETE',
                    success: function (response) {
                        if (response.status == "success") {
                            Swal.fire({
                                icon: 'success',
                                title: 'BERHASIL!',
                                text: 'DATA BERHASIL DIHAPUS!',
                                showConfirmButton: false,
                                timer: 3000
                            }).then(function () {
                                location.reload();
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'GAGAL!',
                                text: 'DATA GAGAL DIHAPUS!',
                                showConfirmButton: false,
                                timer: 3000
                            }).then(function () {
                                location.reload();
                            });
                        }
                    }
                });
            }
        })
    }
</script>
@endsection
