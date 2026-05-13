<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Backlog ajax</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/feather-icons"></script>
</head>

<body class="bg-slate-100 min-h-screen px-10 pb-10 pt-20">

    {{-- Hal Utama --}}
    <div class="max-w-7xl mx-auto">
        <div class="bg-white shadow-xl rounded-3xl p-8">

            {{-- HEADER --}}
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-slate-800">
                        Backlog AJAX
                    </h1>

                    <p class="text-slate-500 mt-2 text-base">
                        Lorem ipsum dolor sit amet.
                    </p>
                </div>

                <a
                    href="/create"
                    class="text-white bg-blue-500 font-medium rounded-md transition px-5 py-1.5
                    hover:ring-2 ring-blue-500 hover:bg-white hover:text-blue-500"
                >
                    Tambah
                </a>
            </div>

            {{-- TABLE --}}
            <div class="overflow-x-auto border border-slate-200">
                <table class="w-full">
                    <thead class="bg-slate-200 text-slate-700">
                        <tr>
                            <th class="p-5 text-center whitespace-nowrap">
                                No
                            </th>
                            <th class="p-5 text-center whitespace-nowrap">
                                Tanggal
                            </th>
                            <th class="p-5 text-left whitespace-nowrap">
                                Deskripsi
                            </th>
                            <th class="p-5 text-center whitespace-nowrap">
                                Teknologi
                            </th>
                            <th class="p-5 text-center whitespace-nowrap">
                                Estimasi
                            </th>
                            <th class="p-5 text-center whitespace-nowrap">
                                Presentase
                            </th>
                            <th class="p-5 text-center whitespace-nowrap">
                                Status
                            </th>
                            <th class="p-5 text-center whitespace-nowrap">
                                Aksi
                            </th>
                        </tr>
                    </thead>

                    {{-- BODY --}}
                    <tbody class="divide-y divide-slate-200">
                        @forelse($backlogs as $backlog)
                            <tr id="row-{{ $backlog->id }}" class="bg-white hover:bg-slate-50 transition align-top">
                                <td class="p-5 text-center font-semibold whitespace-nowrap">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="p-5 text-center whitespace-nowrap">
                                    {{ $backlog->tanggal }}
                                </td>

                                <td class="p-5 max-w-xs break-words whitespace-normal leading-7 text-slate-700">
                                    {{ $backlog->deskripsi }}
                                </td>

                                <td class="p-5 text-center whitespace-nowrap">
                                    {{ $backlog->teknologi }}
                                </td>

                                <td class="p-5 text-center whitespace-nowrap">
                                    {{ $backlog->estimasi }} Jam
                                </td>

                                <td class="p-5 text-center whitespace-nowrap">
                                    {{ $backlog->presentase }}%
                                </td>

                                <td class="p-5 text-center whitespace-nowrap">
                                    @if($backlog->status == 'Belum')
                                        <span class="bg-red-100 text-red-500 px-4 py-2 rounded-full text-sm font-medium inline-block">
                                            Belum
                                        </span>
                                    @elseif($backlog->status == 'On Progress')
                                        <span class="bg-yellow-100 text-yellow-500 px-4 py-2 rounded-full text-sm font-medium inline-block">
                                            On Progress
                                        </span>
                                    @else
                                        <span class="bg-green-100 text-green-600 px-4 py-2 rounded-full text-sm font-medium inline-block">
                                            Selesai
                                        </span>
                                    @endif
                                </td>

                                {{-- AKSI --}}
                                <td class="p-5 whitespace-nowrap">
                                    <div class="flex items-center justify-center gap-2">

                                        <!-- Edit -->
                                        <a href="/edit/{{ $backlog->id }}"
                                            class="w-10 h-10 flex items-center justify-center
                                            bg-yellow-400 hover:ring-2 ring-yellow-400
                                            text-white rounded-xl transition shadow-sm"
                                        >
                                            <i
                                                data-feather="edit"
                                                class="w-4 h-4"
                                            ></i>
                                        </a>

                                        <!-- Hapus -->
                                        <button
                                            onclick="openDeleteModal({{ $backlog->id }})"
                                            class="w-10 h-10 flex items-center justify-center
                                                bg-red-500 hover:ring-2 ring-red-500
                                                text-white rounded-xl transition shadow-sm"
                                        >
                                            <i
                                                data-feather="trash-2"
                                                class="w-4 h-4"
                                            ></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                        <tr>
                            <td
                                colspan="8"
                                class="text-center py-16 text-slate-500 bg-white"
                            >
                                Belum ada backlog
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Validasi Delete --}}
    <div
        id="deleteModal"
        class="hidden fixed inset-0 bg-black/40 flex items-center justify-center z-50">
        <div class="bg-white w-full max-w-md rounded-3xl p-7 shadow-2xl">
            <h2 class="text-2xl font-bold text-slate-900 mb-3">
                Hapus Backlog
            </h2>

            <p class="text-slate-500 leading-7 mb-6">
                Apakah kamu yakin ingin menghapus backlog ini?
            </p>

            <div class="flex justify-end gap-3">
                <button
                    onclick="closeDeleteModal()"
                    class="bg-slate-200 px-5 py-2 rounded-xl hover:ring-1 ring-slate-300 hover:bg-slate-300"
                >
                    Batal
                </button>

                <button
                    onclick="deleteBacklog()"
                    class="bg-red-500 text-white px-5 py-2 rounded-xl hover:ring-1 ring-red-600 hover:bg-red-600"
                >
                    Hapus
                </button>
            </div>
        </div>
    </div>

    {{-- Pop up --}}
    <div id="successPopup" class="hidden fixed top-3 right-3 bg-white rounded-xl shadow-2xl z-50 overflow-hidden transition-all duration-300">
        <div class="px-3 py-2">
            <div class="flex items-center gap-3">
                    <i
                        data-feather="check-circle"
                        class="w-5 h-5"
                    ></i>

                <div>
                    <h3 class="font-semibold text-sm"></h3>
                    <p class="text-[10px]"></p>
                </div>
            </div>
        </div>

        <div class="w-full h-[3px] bg-white">
            <div
                id="timerBar"
                class="h-full bg-slate-200"
                style="width: 100%; transition: width 5s linear;"
            ></div>
        </div>
    </div>

    <script>
        let deleteId = null;

        function openDeleteModal(id)
        {
            deleteId = id;

            document
                .getElementById('deleteModal')
                .classList.remove('hidden');
        }

        function closeDeleteModal()
        {
            document
                .getElementById('deleteModal')
                .classList.add('hidden');
        }

        async function deleteBacklog()
        {
            const response = await fetch(`/backlogs/${deleteId}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
            });

            const result = await response.json();
            if(result.success)
            {
                closeDeleteModal();

                const row = document.getElementById(`row-${deleteId}`);
                if(row)
                {
                    row.remove();
                }

                showPopup(
                    result.type, 
                    result.judul, 
                    result.message
                );
            }
        }

        function showPopup(type, judul, message)
        {
            const popup = document.getElementById('successPopup');
            const text = popup.querySelector('p');
            const title = popup.querySelector('h3');
            const timerBar = document.getElementById('timerBar');

            popup.classList.remove(
                'hidden',
                'bg-white',
                'ring-1',
                'ring-green-500',
                'ring-yellow-500',
                'ring-red-500'
            );

            popup.classList.remove('opacity-0');

            if(type === 'create')
            {
                popup.classList.add(
                    'bg-white', 
                    'ring-1', 
                    'ring-green-500',
                    'text-green-500'
                );
                title.innerText = judul;
            }

            if(type === 'update')
            {
                popup.classList.add(
                    'bg-white', 
                    'ring-1', 
                    'ring-yellow-500',
                    'text-yellow-500'
                );
                title.innerText = judul;
            }

            if(type === 'delete')
            {
                popup.classList.add(
                    'bg-white', 
                    'ring-1', 
                    'ring-red-500',
                    'text-red-500'
                );
                title.innerText = judul;
            }

            text.innerText = message;
            timerBar.style.transition = 'none';
            timerBar.style.width = '100%';

            setTimeout(() => {
                timerBar.style.transition = 'width 5s linear';
                timerBar.style.width = '0%';
            }, 50);

            setTimeout(() => {
                popup.classList.add(
                    'opacity-0',
                    'transition',
                    'duration-500'
                );

                setTimeout(() => {

                    popup.classList.add('hidden');

                }, 500);
            }, 5000);
        }

        document.addEventListener('DOMContentLoaded', () => {
            @if(session('popup'))
                showPopup(
                    "{{ session('popup.type') }}",
                    "{{ session('popup.judul') }}",
                    "{{ session('popup.message') }}"
                );
            @endif
        });

        feather.replace();
    </script>
</body>
</html>