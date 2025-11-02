<!DOCTYPE html>

<html class="light" lang="en"><head>
<meta charset="utf-8"/>
<meta content="width=device-width, initial-scale=1.0" name="viewport"/>
<title>SPM Management Dashboard</title>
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
      min-height: max(884px, 100dvh);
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
<button class="relative flex h-12 min-w-0 cursor-pointer items-center justify-center gap-2 overflow-hidden rounded-full bg-transparent p-0 text-slate-800 dark:text-slate-200" onclick="goToProfile()">
<span class="material-symbols-outlined text-2xl">notifications</span>
<div class="absolute right-2 top-2 h-2.5 w-2.5 rounded-full border-2 border-background-light bg-red-500 dark:border-background-dark"></div>
</button>
</div>
</div>
<p class="text-[28px] font-bold leading-tight tracking-tight text-slate-900 dark:text-slate-50">Selamat Datang, Budi</p>
</div>
<!-- Card -->
<div class="p-4 @container">
<div class="flex flex-col items-stretch justify-start rounded-xl shadow-sm bg-slate-800 dark:bg-slate-900 text-white @xl:flex-row @xl:items-start">
<div class="flex w-full min-w-72 grow flex-col items-stretch justify-center gap-1 p-5 @xl:px-4">
<p class="text-sm font-normal leading-normal text-slate-300">SPM Mendatang</p>
<p class="text-3xl font-bold leading-tight tracking-tight text-amber-400">1 Hari 14 Jam</p>
<div class="mt-2 flex items-end justify-between gap-3">
<div class="flex flex-col gap-1">
<p class="text-base font-normal leading-normal text-slate-300">Jatuh tempo: 25 Desember 2024</p>
<a class="flex items-center gap-1 text-base font-medium leading-normal text-white hover:underline" href="{{ route('spm-details') }}">
<span>Lihat Detail</span>
<span class="material-symbols-outlined text-base">arrow_forward</span>
</a>
</div>
</div>
</div>
</div>
</div>
<!-- Carousel -->
<div class="flex overflow-y-auto [-ms-scrollbar-style:none] [scrollbar-width:none] [&amp;::-webkit-scrollbar]:hidden">
<div class="flex w-full items-stretch gap-3 px-4">
<div class="flex h-full flex-1 flex-col gap-2 rounded-xl bg-slate-50 p-4 shadow-sm dark:bg-slate-800">
<span class="material-symbols-outlined text-3xl text-primary">calendar_today</span>
<div>
<p class="text-base font-medium leading-normal text-slate-900 dark:text-slate-50">SPM Hari Ini</p>
<p class="text-sm font-normal leading-normal text-slate-500 dark:text-slate-400">3 SPM</p>
</div>
</div>
<div class="flex h-full flex-1 flex-col gap-2 rounded-xl border border-amber-500/50 bg-amber-50 p-4 shadow-sm dark:border-amber-400/50 dark:bg-amber-900/20">
<span class="material-symbols-outlined text-3xl text-amber-500 dark:text-amber-400">pending_actions</span>
<div>
<p class="text-base font-medium leading-normal text-slate-900 dark:text-slate-50">Tugas Tertunda</p>
<p class="text-sm font-normal leading-normal text-amber-600 dark:text-amber-400">2 Tugas</p>
</div>
</div>
</div>
</div>
<!-- SectionHeader -->
<h3 class="px-4 pb-2 pt-6 text-lg font-bold leading-tight tracking-tight text-slate-900 dark:text-slate-50">Progres SPM Bulan Ini</h3>
<!-- ProgressBar -->
<div class="flex flex-col gap-3 px-4">
<div class="rounded-xl bg-slate-50 p-4 shadow-sm dark:bg-slate-800">
<div class="flex justify-between gap-6">
<p class="text-base font-medium leading-normal text-slate-900 dark:text-slate-50">Selesai</p>
<p class="text-sm font-normal leading-normal text-slate-900 dark:text-slate-50">75%</p>
</div>
<div class="my-2 rounded-full bg-slate-200 dark:bg-slate-700">
<div class="h-2 rounded-full bg-primary" style="width: 75%;"></div>
</div>
<p class="text-sm font-normal leading-normal text-slate-500 dark:text-slate-400">3 dari 4 SPM selesai</p>
</div>
</div>
<!-- SectionHeader -->
<h3 class="px-4 pb-2 pt-6 text-lg font-bold leading-tight tracking-tight text-slate-900 dark:text-slate-50">Akses Cepat</h3>
<!-- Quick Actions Grid -->
<div class="grid grid-cols-2 gap-4 px-4">
<a class="flex flex-col items-center justify-center gap-2 rounded-xl bg-slate-50 p-4 text-center shadow-sm dark:bg-slate-800 dark:hover:bg-slate-700" href="{{ route('select-type') }}">
<div class="flex size-12 items-center justify-center rounded-full bg-primary/10 dark:bg-primary/20">
<span class="material-symbols-outlined text-2xl text-primary">add_circle</span>
</div>
<p class="text-sm font-medium text-slate-800 dark:text-slate-200">Buat SPM Baru</p>
</a>
<a class="flex flex-col items-center justify-center gap-2 rounded-xl bg-slate-50 p-4 text-center shadow-sm dark:bg-slate-800 dark:hover:bg-slate-700" href="{{ route('spm-list') }}">
<div class="flex size-12 items-center justify-center rounded-full bg-primary/10 dark:bg-primary/20">
<span class="material-symbols-outlined text-2xl text-primary">list_alt</span>
</div>
<p class="text-sm font-medium text-slate-800 dark:text-slate-200">Daftar SPM Saya</p>
</a>
<a class="flex flex-col items-center justify-center gap-2 rounded-xl bg-slate-50 p-4 text-center shadow-sm dark:bg-slate-800 dark:hover:bg-slate-700" href="#">
<div class="flex size-12 items-center justify-center rounded-full bg-primary/10 dark:bg-primary/20">
<span class="material-symbols-outlined text-2xl text-primary">support_agent</span>
</div>
<p class="text-sm font-medium text-slate-800 dark:text-slate-200">Chatbot Panduan</p>
</a>
<a class="flex flex-col items-center justify-center gap-2 rounded-xl bg-slate-50 p-4 text-center shadow-sm dark:bg-slate-800 dark:hover:bg-slate-700" href="{{ route('profile') }}">
<div class="flex size-12 items-center justify-center rounded-full bg-primary/10 dark:bg-primary/20">
<span class="material-symbols-outlined text-2xl text-primary">notifications_active</span>
</div>
<p class="text-sm font-medium text-slate-800 dark:text-slate-200">Pengaturan Notifikasi</p>
</a>
</div>
</div>
<!-- Bottom Navigation Bar -->
<div class="fixed bottom-0 left-0 z-50 h-20 w-full border-t border-slate-200 bg-background-light dark:border-slate-700 dark:bg-slate-800">
<div class="grid h-full max-w-lg grid-cols-4 mx-auto font-medium">
<a class="inline-flex flex-col items-center justify-center px-5 text-primary dark:text-primary" href="{{ route('dashboard') }}">
<span class="material-symbols-outlined mb-1 text-2xl" style="font-variation-settings: 'FILL' 1;">home</span>
<span class="text-xs">Home</span>
</a>
<a class="inline-flex flex-col items-center justify-center px-5 text-slate-500 hover:text-primary dark:text-slate-400 dark:hover:text-primary" href="{{ route('spm-list') }}">
<span class="material-symbols-outlined mb-1 text-2xl">folder_managed</span>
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
function goToProfile() {
    window.location.href = '{{ route('profile') }}';
}
</script>
</body></html>
