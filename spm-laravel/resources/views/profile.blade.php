<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Profil - SPM Manager</title>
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
    <script>
        function showEditForm() {
            document.getElementById('profile-view').classList.add('hidden');
            document.getElementById('profile-edit').classList.remove('hidden');
        }

        function cancelEdit() {
            document.getElementById('profile-edit').classList.add('hidden');
            document.getElementById('profile-view').classList.remove('hidden');
        }

        function showSettings() {
            document.getElementById('notification-settings').classList.add('hidden');
            document.getElementById('app-settings').classList.remove('hidden');
        }

        function showNotifications() {
            document.getElementById('app-settings').classList.add('hidden');
            document.getElementById('notification-settings').classList.remove('hidden');
        }

        function showHelp() {
            document.getElementById('notification-settings').classList.add('hidden');
            document.getElementById('app-settings').classList.add('hidden');
            document.getElementById('help-section').classList.remove('hidden');
        }

        function toggleDarkMode() {
            document.documentElement.classList.toggle('dark');
        }
    </script>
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
<p class="text-[28px] font-bold leading-tight tracking-tight text-slate-900 dark:text-slate-50">Profil</p>
</div>
<!-- Profile Content -->
<div class="px-4 py-4">
<div class="space-y-6">
<!-- Profile Info -->
<div id="profile-view" class="rounded-xl bg-slate-50 p-4 shadow-sm dark:bg-slate-800">
<div class="flex items-center gap-4">
@php
$userPhotoView = session('user_photo') ? asset('storage/' . session('user_photo')) : "https://lh3.googleusercontent.com/aida-public/AB6AXuD9eNEvyAAfnoaQRzWoNqnUWlr_AuvaHA_AxD0nvHCGoTEQpNZyKQCB5LiLblcCcihS_ieB0Lqau1Pa675i9SlS933smumuJfItt5rOHmMHEwmmOQP6XWLIqpZUNa5y5fDGI3ibeMba4SspKZSdhLi286Xeol-zoSQedP5nGPG0sVaD8kgqLeRkj_savZw_A4j94m24n1Ih4kKDk3U0LLnB0c3_2IersV0oprw4ax9XAe8j5zcvx3Cu-J86s17LNCHzHfIZg75xRSM";
@endphp
<div class="aspect-square size-16 rounded-full bg-cover bg-center bg-no-repeat" style="background-image: url('{{ $userPhotoView }}');"></div>
<div>
<p class="text-lg font-bold text-slate-900 dark:text-slate-50">{{ session('user_name', 'Budi Santoso') }}</p>
<p class="text-sm font-normal text-slate-500 dark:text-slate-400">{{ session('user_email', 'budi.santoso@company.com') }}</p>
<p class="text-sm font-normal text-slate-500 dark:text-slate-400">{{ session('user_position', 'Manager Procurement') }}</p>
</div>
</div>
</div>

<!-- Edit Profile Form -->
<div id="profile-edit" class="rounded-xl bg-slate-50 p-4 shadow-sm dark:bg-slate-800 hidden">
<form id="edit-profile-form" method="POST" action="{{ route('profile.update') }}">
@csrf
<div class="space-y-4">
<div class="flex items-center gap-4">
@php
$userPhoto = session('user_photo') ? asset('storage/' . session('user_photo')) : 'https://lh3.googleusercontent.com/aida-public/AB6AXuD9eNEvyAAfnoaQRzWoNqnUWlr_AuvaHA_AxD0nvHCGoTEQpNZyKQCB5LiLblcCcihS_ieB0Lqau1Pa675i9SlS933smumuJfItt5rOHmMHEwmmOQP6XWLIqpZUNa5y5fDGI3ibeMba4SspKZSdhLi286Xeol-zoSQedP5nGPG0sVaD8kgqLeRkj_savZw_A4j94m24n1Ih4kKDk3U0LLnB0c3_2IersV0oprw4ax9XAe8j5zcvx3Cu-J86s17LNCHzHfIZg75xRSM';
@endphp
<div class="aspect-square size-16 rounded-full bg-cover bg-center bg-no-repeat relative" style="background-image: url('{{ $userPhoto }}');">
<label for="profile-photo" class="absolute inset-0 flex items-center justify-center bg-black bg-opacity-50 rounded-full cursor-pointer opacity-0 hover:opacity-100 transition-opacity">
<span class="material-symbols-outlined text-white">camera_alt</span>
</label>
<input type="file" id="profile-photo" name="profile_photo" class="hidden" accept="image/*">
</div>
<div class="flex-1 space-y-3">
<div>
<label class="block text-sm font-medium text-slate-700 dark:text-slate-300">Nama Lengkap</label>
<input type="text" name="name" value="{{ session('user_name', 'Budi Santoso') }}" class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary dark:bg-slate-700 dark:border-slate-600 dark:text-white">
</div>
<div>
<label class="block text-sm font-medium text-slate-700 dark:text-slate-300">Email</label>
<input type="email" name="email" value="{{ session('user_email', 'budi.santoso@company.com') }}" class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary dark:bg-slate-700 dark:border-slate-600 dark:text-white">
</div>
<div>
<label class="block text-sm font-medium text-slate-700 dark:text-slate-300">Jabatan</label>
<input type="text" name="position" value="{{ session('user_position', 'Manager Procurement') }}" class="mt-1 block w-full px-3 py-2 border border-slate-300 rounded-md shadow-sm focus:outline-none focus:ring-primary focus:border-primary dark:bg-slate-700 dark:border-slate-600 dark:text-white">
</div>
</div>
</div>
<div class="flex gap-3 pt-4">
<button type="submit" class="flex-1 bg-primary text-white py-2 px-4 rounded-md hover:bg-primary/90 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2">
Simpan
</button>
<button type="button" onclick="cancelEdit()" class="flex-1 bg-slate-300 text-slate-700 py-2 px-4 rounded-md hover:bg-slate-400 focus:outline-none focus:ring-2 focus:ring-slate-500 focus:ring-offset-2 dark:bg-slate-600 dark:text-slate-200 dark:hover:bg-slate-500">
Batal
</button>
</div>
</div>
</form>
</div>
<!-- Profile Options -->
<div class="space-y-2">
<a class="flex items-center justify-between rounded-xl bg-slate-50 p-4 shadow-sm dark:bg-slate-800 dark:hover:bg-slate-700" href="#" onclick="showEditForm()">
<div class="flex items-center gap-3">
<span class="material-symbols-outlined text-2xl text-primary">edit</span>
<p class="text-base font-medium text-slate-900 dark:text-slate-50">Edit Profil</p>
</div>
<span class="material-symbols-outlined text-xl text-slate-400">chevron_right</span>
</a>
<a class="flex items-center justify-between rounded-xl bg-slate-50 p-4 shadow-sm dark:bg-slate-800 dark:hover:bg-slate-700" href="#">
<div class="flex items-center gap-3">
<span class="material-symbols-outlined text-2xl text-primary">notifications_active</span>
<p class="text-base font-medium text-slate-900 dark:text-slate-50">Pengaturan Notifikasi</p>
</div>
<span class="material-symbols-outlined text-xl text-slate-400">chevron_right</span>
</a>
<a class="flex items-center justify-between rounded-xl bg-slate-50 p-4 shadow-sm dark:bg-slate-800 dark:hover:bg-slate-700" href="#" onclick="showSettings()">
<div class="flex items-center gap-3">
<span class="material-symbols-outlined text-2xl text-primary">settings</span>
<p class="text-base font-medium text-slate-900 dark:text-slate-50">Pengaturan</p>
</div>
<span class="material-symbols-outlined text-xl text-slate-400">chevron_right</span>
</a>
<a class="flex items-center justify-between rounded-xl bg-slate-50 p-4 shadow-sm dark:bg-slate-800 dark:hover:bg-slate-700" href="#" onclick="showHelp()">
<div class="flex items-center gap-3">
<span class="material-symbols-outlined text-2xl text-primary">help</span>
<p class="text-base font-medium text-slate-900 dark:text-slate-50">Bantuan</p>
</div>
<span class="material-symbols-outlined text-xl text-slate-400">chevron_right</span>
</a>
<a class="flex items-center justify-between rounded-xl bg-slate-50 p-4 shadow-sm dark:bg-slate-800 dark:hover:bg-slate-700" href="#">
<div class="flex items-center gap-3">
<span class="material-symbols-outlined text-2xl text-red-500">logout</span>
<p class="text-base font-medium text-slate-900 dark:text-slate-50">Keluar</p>
</div>
<span class="material-symbols-outlined text-xl text-slate-400">chevron_right</span>
</a>
</div>
<!-- Notification Settings -->
<div id="notification-settings" class="mt-6 rounded-xl bg-slate-50 p-4 shadow-sm dark:bg-slate-800">
<form method="POST" action="{{ route('profile.notifications.update') }}">
@csrf
<h3 class="text-lg font-bold text-slate-900 dark:text-slate-50 mb-4">Pengaturan Notifikasi</h3>
<div class="space-y-4">
<div class="flex items-center justify-between">
<p class="text-base font-medium text-slate-900 dark:text-slate-50">Notifikasi SPM Mendatang</p>
<label class="relative inline-flex items-center cursor-pointer">
<input type="checkbox" name="upcoming_spm" value="1" class="sr-only peer" {{ session('notifications.upcoming_spm', true) ? 'checked' : '' }}>
<div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
</label>
</div>
<div class="flex items-center justify-between">
<p class="text-base font-medium text-slate-900 dark:text-slate-50">Notifikasi Tenggat SPM</p>
<label class="relative inline-flex items-center cursor-pointer">
<input type="checkbox" name="deadline_spm" value="1" class="sr-only peer" {{ session('notifications.deadline_spm', true) ? 'checked' : '' }}>
<div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
</label>
</div>
<div class="flex items-center justify-between">
<p class="text-base font-medium text-slate-900 dark:text-slate-50">Notifikasi Status SPM</p>
<label class="relative inline-flex items-center cursor-pointer">
<input type="checkbox" name="status_spm" value="1" class="sr-only peer" {{ session('notifications.status_spm', false) ? 'checked' : '' }}>
<div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
</label>
</div>
<div class="flex items-center justify-between">
<p class="text-base font-medium text-slate-900 dark:text-slate-50">Notifikasi Email</p>
<label class="relative inline-flex items-center cursor-pointer">
<input type="checkbox" name="email_notifications" value="1" class="sr-only peer" {{ session('notifications.email_notifications', true) ? 'checked' : '' }}>
<div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
</label>
</div>
<div class="flex items-center justify-between">
<p class="text-base font-medium text-slate-900 dark:text-slate-50">Notifikasi Push</p>
<label class="relative inline-flex items-center cursor-pointer">
<input type="checkbox" name="push_notifications" value="1" class="sr-only peer" {{ session('notifications.push_notifications', false) ? 'checked' : '' }}>
<div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
</label>
</div>
</div>
<div class="flex gap-3 pt-4">
<button type="submit" class="flex-1 bg-primary text-white py-2 px-4 rounded-md hover:bg-primary/90 focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2">
Simpan Pengaturan
</button>
</div>
</form>
</div>
<!-- App Settings -->
<div id="app-settings" class="mt-6 rounded-xl bg-slate-50 p-4 shadow-sm dark:bg-slate-800 hidden">
<h3 class="text-lg font-bold text-slate-900 dark:text-slate-50 mb-4">Pengaturan Aplikasi</h3>
<div class="space-y-4">
<div class="flex items-center justify-between">
<p class="text-base font-medium text-slate-900 dark:text-slate-50">Mode Gelap</p>
<label class="relative inline-flex items-center cursor-pointer">
<input type="checkbox" class="sr-only peer" onchange="toggleDarkMode()">
<div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
</label>
</div>
<div class="flex items-center justify-between">
<p class="text-base font-medium text-slate-900 dark:text-slate-50">Bahasa</p>
<select class="bg-white dark:bg-slate-700 border border-slate-300 dark:border-slate-600 rounded-md px-3 py-2 text-slate-900 dark:text-white">
<option>Indonesia</option>
<option>English</option>
</select>
</div>
<div class="flex items-center justify-between">
<p class="text-base font-medium text-slate-900 dark:text-slate-50">Notifikasi Suara</p>
<label class="relative inline-flex items-center cursor-pointer">
<input type="checkbox" class="sr-only peer" checked>
<div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-blue-300 dark:peer-focus:ring-blue-800 rounded-full peer dark:bg-gray-700 peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all dark:border-gray-600 peer-checked:bg-blue-600"></div>
</label>
</div>
</div>
</div>
<!-- Help Section -->
<div id="help-section" class="mt-6 rounded-xl bg-slate-50 p-4 shadow-sm dark:bg-slate-800 hidden">
<h3 class="text-lg font-bold text-slate-900 dark:text-slate-50 mb-4">Bantuan</h3>
<div class="space-y-4">
<div class="border-b border-slate-200 dark:border-slate-700 pb-4">
<h4 class="text-base font-semibold text-slate-900 dark:text-slate-50 mb-2">Panduan Penggunaan Aplikasi</h4>
<p class="text-sm text-slate-600 dark:text-slate-400">Pelajari cara menggunakan fitur-fitur SPM Manager untuk mengelola dokumen procurement dengan efisien.</p>
</div>
<div class="border-b border-slate-200 dark:border-slate-700 pb-4">
<h4 class="text-base font-semibold text-slate-900 dark:text-slate-50 mb-2">FAQ</h4>
<p class="text-sm text-slate-600 dark:text-slate-400">Temukan jawaban atas pertanyaan umum tentang penggunaan aplikasi.</p>
</div>
<div class="border-b border-slate-200 dark:border-slate-700 pb-4">
<h4 class="text-base font-semibold text-slate-900 dark:text-slate-50 mb-2">Kontak Dukungan</h4>
<p class="text-sm text-slate-600 dark:text-slate-400">Hubungi tim dukungan teknis untuk bantuan lebih lanjut.</p>
</div>
<div class="pt-4">
<h4 class="text-base font-semibold text-slate-900 dark:text-slate-50 mb-2">Versi Aplikasi</h4>
<p class="text-sm text-slate-600 dark:text-slate-400">SPM Manager v1.0.0</p>
</div>
</div>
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
<a class="inline-flex flex-col items-center justify-center px-5 text-slate-500 hover:text-primary dark:text-slate-400 dark:hover:text-primary" href="{{ route('spm-list') }}">
<span class="material-symbols-outlined mb-1 text-2xl">folder_managed</span>
<span class="text-xs">Daftar SPM</span>
</a>
<a class="inline-flex flex-col items-center justify-center px-5 text-slate-500 hover:text-primary dark:text-slate-400 dark:hover:text-primary" href="{{ route('history') }}">
<span class="material-symbols-outlined mb-1 text-2xl">history</span>
<span class="text-xs">Riwayat</span>
</a>
<a class="inline-flex flex-col items-center justify-center px-5 text-primary dark:text-primary" href="{{ route('profile') }}">
<span class="material-symbols-outlined mb-1 text-2xl" style="font-variation-settings: 'FILL' 1;">person</span>
<span class="text-xs">Profil</span>
</a>
</div>
</div>
</div>
</body>
</html>
