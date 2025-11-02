<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Daftar SPM - SPM Manager</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;700;900&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>
    <script>
        tailwind.config = {
          darkMode: "class",
          theme: {
            extend: {
              colors: {
                "primary": "#1173d4",
                "background-light": "#f6f7f8",
                "background-dark": "#101922",
              },
              fontFamily: {
                "display": ["Public Sans"]
              },
              borderRadius: {
                "DEFAULT": "0.25rem",
                "lg": "0.5rem",
                "xl": "0.75rem",
                "full": "9999px"
              },
            },
          },
        }
      </script>
    <style>
        .material-symbols-outlined {
          font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
      </style>
    <style>
        body {
          min-block-size: max(884px, 100vb);
        }
      </style>
</head>
<body class="font-display">
<div class="relative flex min-h-screen w-full flex-col bg-background-light dark:bg-background-dark group/design-root overflow-x-hidden">
<div class="flex-grow pb-28">
<!-- TopAppBar -->
<div class="flex flex-col gap-2 bg-background-light dark:bg-background-dark p-4 pb-2">
<div class="flex h-12 items-center justify-between">
<div class="flex size-12 shrink-0 items-center">
<div class="aspect-square size-10 rounded-full bg-cover bg-center bg-no-repeat" data-alt="User profile avatar" style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuD9eNEvyAAfnoaQRzWoNqnUWlr_AuvaHA_AxD0nvHCGoTEQpNZyKQCB5LiLblcCcihS_ieB0Lqau1Pa675i9SlS933smumuJfItt5rOHmMHEwmmOQP6XWLIqpZUNa5y5fDGI3ibeMba4SspKZSdhLi286Xeol-zoSQedP5nGPG0sVaD8kgqLeRkj_savZw_A4j94m24n1Ih4kKDk3U0LLnB0c3_2IersV0oprw4ax9XAe8j5zcvx3Cu-J86s17LNCHzHfIZg75xRSM');"></div>
</div>
<div class="flex items-center justify-end gap-2">
<form action="{{ route('reminder.kirimSemua') }}" method="POST" class="inline">
    @csrf
    <button type="submit" class="inline-flex items-center gap-2 px-4 py-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium rounded-lg transition-colors duration-200">
        <span class="material-symbols-outlined text-lg">send</span>
        Kirim Pengingat WA
    </button>
</form>
<button class="relative flex h-12 min-w-0 cursor-pointer items-center justify-center gap-2 overflow-hidden rounded-full bg-transparent p-0 text-slate-800 dark:text-slate-200">
<span class="material-symbols-outlined text-2xl">notifications</span>
<div class="absolute right-2 top-2 h-2.5 w-2.5 rounded-full border-2 border-background-light bg-red-500 dark:border-background-dark"></div>
</button>
</div>
</div>
<p class="text-[28px] font-bold leading-tight tracking-tight text-slate-900 dark:text-slate-50">Daftar SPM Saya</p>

@if(session('success'))
<div class="mt-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg">
    {{ session('success') }}
</div>
@endif
@if(session('error'))
<div class="mt-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg">
    {{ session('error') }}
</div>
@endif
</div>
<!-- SPM List -->
<div class="px-4 py-4">
<div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm overflow-hidden">
<div class="overflow-x-auto">
<table class="w-full">
<thead class="bg-slate-50 dark:bg-slate-700">
<tr>
<th class="px-4 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">No</th>
<th class="px-4 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Nama Pegawai</th>
<th class="px-4 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Unit / Bidang</th>
<th class="px-4 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">No. WhatsApp</th>
<th class="px-4 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Jenis Laporan SPM</th>
<th class="px-4 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Periode / Target</th>
<th class="px-4 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Tanggal Mulai</th>
<th class="px-4 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Tanggal Deadline</th>
<th class="px-4 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Status</th>
<th class="px-4 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">Aksi</th>
</tr>
</thead>
<tbody class="divide-y divide-slate-200 dark:divide-slate-600">
@forelse($spms as $index => $spm)
<tr class="hover:bg-slate-50 dark:hover:bg-slate-700">
<td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-slate-900 dark:text-slate-50">{{ $index + 1 }}</td>
<td class="px-4 py-4 whitespace-nowrap text-sm text-slate-900 dark:text-slate-50">{{ $spm->employee->name }}</td>
<td class="px-4 py-4 whitespace-nowrap text-sm text-slate-500 dark:text-slate-400">{{ $spm->employee->position }}</td>
<td class="px-4 py-4 whitespace-nowrap text-sm text-slate-900 dark:text-slate-50">
    <input type="text" id="phone-{{ $spm->employee->id }}" value="{{ $spm->employee->phone ?? '' }}" data-employee-id="<?php echo $spm->employee->id; ?>" class="w-full px-2 py-1 border border-gray-300 rounded text-sm focus:outline-none focus:ring-2 focus:ring-primary" placeholder="Masukkan nomor WA" onchange="updatePhoneNumber(this.dataset.employeeId, this.value)">
</td>
<td class="px-4 py-4 whitespace-nowrap text-sm text-slate-900 dark:text-slate-50">{{ $spm->jenis_laporan }}</td>
<td class="px-4 py-4 whitespace-nowrap text-sm text-slate-500 dark:text-slate-400">{{ $spm->periode }}</td>
<td class="px-4 py-4 whitespace-nowrap text-sm text-slate-500 dark:text-slate-400">{{ $spm->tanggal_mulai->format('d-m-Y') }}</td>
<td class="px-4 py-4 whitespace-nowrap text-sm text-slate-500 dark:text-slate-400">{{ $spm->tanggal_deadline->format('d-m-Y') }}</td>
<td class="px-4 py-4 whitespace-nowrap">
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
@if($spm->status == 'Belum Lapor') bg-amber-100 text-amber-800 dark:bg-amber-900/20 dark:text-amber-400
@elseif($spm->status == 'Proses') bg-blue-100 text-blue-800 dark:bg-blue-900/20 dark:text-blue-400
@else bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-400
@endif">
{{ $spm->status }}
</span>
</td>
<td class="px-4 py-4 whitespace-nowrap text-sm">
    <button data-employee-id="<?php echo $spm->employee->id; ?>" onclick="kirimWA(this.dataset.employeeId)" class="inline-flex items-center gap-1 px-3 py-1 bg-blue-600 hover:bg-blue-700 text-white text-xs font-medium rounded transition-colors duration-200">
        <span class="material-symbols-outlined text-sm">send</span>
        Kirim WA
    </button>
</td>
</tr>
@empty
<tr>
<td colspan="10" class="px-4 py-8 text-center text-slate-500 dark:text-slate-400">
Belum ada SPM yang tersedia
</td>
</tr>
@endforelse
</tbody>
</table>
</div>
</div>
</div>
</div>
<!-- Bottom Navigation Bar -->
<div class="fixed bottom-0 left-0 z-50 h-20 w-full border-t border-slate-200 bg-background-light dark:border-slate-700 dark:bg-slate-800">
<div class="grid h-full max-w-lg grid-cols-4 mx-auto font-medium">
<a class="inline-flex flex-col items-center justify-center px-5 text-slate-500 hover:text-primary dark:text-slate-400 dark:hover:text-primary" href="{{ route('dashboard') }}">
<span class="material-symbols-outlined mb-1 text-2xl">home</span>
<span class="text-xs">Home</span>
</a>
<a class="inline-flex flex-col items-center justify-center px-5 text-primary dark:text-primary" href="{{ route('spm-list') }}">
<span class="material-symbols-outlined mb-1 text-2xl" style="font-variation-settings: 'FILL' 1;">folder_managed</span>
<span class="text-xs">Daftar SPM</span>
</a>
<a class="inline-flex flex-col items-center justify-center px-5 text-slate-500 hover:text-primary dark:text-slate-400 dark:hover:text-primary" href="{{ route('history') }}">
<span class="material-symbols-outlined mb-1 text-2xl">history</span>
<span class="text-xs">Riwayat</span>
</a>
<a class="inline-flex flex-col items-center justify-center px-5 text-slate-500 hover:text-primary dark:text-slate-400 dark:hover:text-primary" href="{{ route('profile') }}">
<span class="material-symbols-outlined mb-1 text-2xl">person</span>
<span class="text-xs">Profil</span>
</a>
</div>
</div>
</div>

<script>
function updatePhoneNumber(employeeId, phoneNumber) {
    fetch('/update-phone', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            employee_id: parseInt(employeeId),
            phone: phoneNumber
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            console.log('Nomor WhatsApp berhasil diperbarui');
        } else {
            console.error('Gagal memperbarui nomor WhatsApp');
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
}

function kirimWA(employeeId) {
    const button = event.target.closest('button');
    const originalText = button.innerHTML;
    button.innerHTML = '<span class="material-symbols-outlined text-sm">hourglass_empty</span> Mengirim...';
    button.disabled = true;

    fetch('/reminder/kirim-individual/' + parseInt(employeeId), {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            button.innerHTML = '<span class="material-symbols-outlined text-sm">check</span> Terkirim';
            button.classList.remove('bg-blue-600', 'hover:bg-blue-700');
            button.classList.add('bg-green-600', 'hover:bg-green-700');
            setTimeout(() => {
                button.innerHTML = originalText;
                button.classList.remove('bg-green-600', 'hover:bg-green-700');
                button.classList.add('bg-blue-600', 'hover:bg-blue-700');
                button.disabled = false;
            }, 3000);
        } else {
            button.innerHTML = '<span class="material-symbols-outlined text-sm">error</span> Gagal';
            button.classList.remove('bg-blue-600', 'hover:bg-blue-700');
            button.classList.add('bg-red-600', 'hover:bg-red-700');
            setTimeout(() => {
                button.innerHTML = originalText;
                button.classList.remove('bg-red-600', 'hover:bg-red-700');
                button.classList.add('bg-blue-600', 'hover:bg-blue-700');
                button.disabled = false;
            }, 3000);
        }
    })
    .catch(error => {
        console.error('Error:', error);
        button.innerHTML = '<span class="material-symbols-outlined text-sm">error</span> Error';
        button.classList.remove('bg-blue-600', 'hover:bg-blue-700');
        button.classList.add('bg-red-600', 'hover:bg-red-700');
        setTimeout(() => {
            button.innerHTML = originalText;
            button.classList.remove('bg-red-600', 'hover:bg-red-700');
            button.classList.add('bg-blue-600', 'hover:bg-blue-700');
            button.disabled = false;
        }, 3000);
    });
}
</script>

</body>
</html>
