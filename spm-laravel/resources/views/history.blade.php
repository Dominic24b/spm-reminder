<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Riwayat SPM - SPM Manager</title>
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
<button class="relative flex h-12 min-w-0 cursor-pointer items-center justify-center gap-2 overflow-hidden rounded-full bg-transparent p-0 text-slate-800 dark:text-slate-200">
<span class="material-symbols-outlined text-2xl">notifications</span>
<div class="absolute right-2 top-2 h-2.5 w-2.5 rounded-full border-2 border-background-light bg-red-500 dark:border-background-dark"></div>
</button>
</div>
</div>
<p class="text-[28px] font-bold leading-tight tracking-tight text-slate-900 dark:text-slate-50">Riwayat SPM</p>
</div>
<!-- History List -->
<div class="px-4 py-4">
<div class="flex flex-col items-center justify-center py-12">
<div class="flex size-16 items-center justify-center rounded-full bg-slate-100 dark:bg-slate-700 mb-4">
<span class="material-symbols-outlined text-3xl text-slate-400 dark:text-slate-500">history</span>
</div>
<p class="text-lg font-medium text-slate-900 dark:text-slate-100 mb-2">Belum ada riwayat SPM</p>
<p class="text-sm text-slate-500 dark:text-slate-400 text-center">Riwayat SPM akan muncul di sini setelah Anda memiliki SPM yang telah diproses</p>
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
<a class="inline-flex flex-col items-center justify-center px-5 text-slate-500 hover:text-primary dark:text-slate-400 dark:hover:text-primary" href="{{ route('spm-list') }}">
<span class="material-symbols-outlined mb-1 text-2xl">folder_managed</span>
<span class="text-xs">Daftar SPM</span>
</a>
<a class="inline-flex flex-col items-center justify-center px-5 text-primary dark:text-primary" href="{{ route('history') }}">
<span class="material-symbols-outlined mb-1 text-2xl" style="font-variation-settings: 'FILL' 1;">history</span>
<span class="text-xs">Riwayat</span>
</a>
<a class="inline-flex flex-col items-center justify-center px-5 text-slate-500 hover:text-primary dark:text-slate-400 dark:hover:text-primary" href="{{ route('profile') }}">
<span class="material-symbols-outlined mb-1 text-2xl">person</span>
<span class="text-xs">Profil</span>
</a>
</div>
</div>
</div>
</body>
</html>
