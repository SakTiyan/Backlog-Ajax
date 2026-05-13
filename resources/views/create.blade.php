<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/feather-icons"></script>
</head>

<body class="bg-slate-100 min-h-screen flex items-center justify-center p-8">
    <div class="w-full max-w-4xl bg-white shadow-2xl rounded-3xl p-10">
        
        {{-- Header --}}
        <div class="flex items-center justify-between mb-10">
            <div>
                <h1 class="text-4xl font-bold text-slate-800">
                    Tambah Backlog
                </h1>
                <p class="text-slate-500 mt-2 text-lg">
                    Lorem ipsum dolor sit amet.
                </p>
            </div>

            <a
                href="/"
                class="ring-2 ring-blue-500 bg-white px-1.5 py-1.5 rounded-full text-blue-500
                    hover:bg-blue-500 hover:text-white"
            >
                <i data-feather="arrow-right"></i>
            </a>
        </div>

        {{-- Form --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block mb-2 text-sm font-medium text-slate-700">
                    Tanggal
                </label>

                <input
                    type="date"
                    id="tanggal"
                    class="w-full border border-slate-300 rounded-2xl px-4 py-3 outline-none focus:ring-1 focus:ring-blue-300"
                >
            </div>

            <div>
                <label class="block mb-2 text-sm font-medium text-slate-700">
                    Teknologi
                </label>

                <input
                    type="text"
                    id="teknologi"
                    placeholder="Contoh: Laravel"
                    class="w-full border border-slate-300 rounded-2xl px-4 py-3 outline-none focus:ring-1 focus:ring-blue-300"
                >
            </div>

            <div>
                <label class="block mb-2 text-sm font-medium text-slate-700">
                    Estimasi (Jam)
                </label>

                <input
                    type="number"
                    id="estimasi"
                    placeholder="Contoh: 3"
                    class="w-full border border-slate-300 rounded-2xl px-4 py-3 outline-none focus:ring-1 focus:ring-blue-300"
                >
            </div>

            <div>
                <label class="block mb-2 text-sm font-medium text-slate-700">
                    Presentase (%)
                </label>

                <input
                    type="number"
                    id="presentase"
                    placeholder="Contoh: 80"
                    class="w-full border border-slate-300 rounded-2xl px-4 py-3 outline-none focus:ring-1 focus:ring-blue-300"
                >
            </div>

            <div class="md:col-span-2">
                <label class="block mb-2 text-sm font-medium text-slate-700">
                    Status
                </label>

                <select
                    id="status"
                    class="w-full border border-slate-300 rounded-2xl px-4 py-3 outline-none focus:ring-1 focus:ring-blue-300">
                    
                    <option value="">
                        Pilih Status
                    </option>
                    <option value="Belum">
                        Belum
                    </option>
                    <option value="On Progress">
                        On Progress
                    </option>
                    <option value="Selesai">
                        Selesai
                    </option>
                </select>
            </div>

            <div class="md:col-span-2">
                <label class="block mb-2 text-sm font-medium text-slate-700">
                    Deskripsi
                </label>

                <textarea
                    id="deskripsi"
                    rows="5"
                    placeholder="Contoh: Belajar............"
                    class="w-full border border-slate-300 rounded-2xl px-4 py-3 outline-none focus:ring-1 focus:ring-blue-300 resize-none"
                ></textarea>
            </div>
        </div>
        
        {{-- Validasi Error --}}
        <div
            id="errorBox"
            class="hidden mt-6 border border-red-200 bg-red-50 rounded-2xl p-5">
            
            <div class="flex items-start gap-3">

            <div class="bg-red-100 p-2 rounded-xl">
                <i data-feather="alert-circle" class="text-red-500 w-5 h-5"></i>
            </div>

            <div class="flex-1">
                <h3 class="text-red-600 font-semibold text-base">
                    Validasi Gagal
                </h3>

                <p class="text-red-500 text-sm mt-1">
                    Semua field wajib diisi sebelum menyimpan backlog.
                </p>

                <ul 
                    id="errorList" 
                    class="mt-3 text-sm text-red-600 list-disc list-inside space-y-1">
                </ul>
                </div>
            </div>
        </div>
    
        <div class="mt-8 flex justify-end">
            <button
                onclick="addBacklog()"
                class="text-white bg-blue-500 rounded-md transition px-7 py-2
                hover:ring-2 ring-blue-500 hover:bg-white hover:text-blue-500"
                >
                Simpan
            </button>
        </div>
    </div>
    
    <script>
        async function addBacklog()
        {
            const errorBox = document.getElementById('errorBox');

            const errorList = document.getElementById('errorList');

            errorBox.classList.add('hidden');

            errorList.innerHTML = '';

            const response = await fetch('/backlogs', {

                method: 'POST',

                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },

                body: JSON.stringify({

                    tanggal: document.getElementById('tanggal').value,

                    teknologi: document.getElementById('teknologi').value,

                    estimasi: document.getElementById('estimasi').value,

                    presentase: document.getElementById('presentase').value,

                    status: document.getElementById('status').value,

                    deskripsi: document.getElementById('deskripsi').value
                })
            });

            const result = await response.json();

            // Validasi Error
            if(response.status === 422)
            {
                errorBox.classList.remove('hidden');

                for(const key in result.errors)
                {
                    const li = document.createElement('li');

                    li.innerText = result.errors[key][0];

                    errorList.appendChild(li);
                }

                return;
            }

            // Success
            if(result.success)
            {
                window.location.href = '/';
            }
        }

        feather.replace();
    </script>
</body>
</html>