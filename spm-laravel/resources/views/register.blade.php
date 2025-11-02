<!DOCTYPE html>
<html class="light" lang="id">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Daftar - SPM Manager</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com" rel="preconnect"/>
    <link crossorigin="" href="https://fonts.gstatic.com" rel="preconnect"/>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;700&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>
    <script>
          tailwind.config = {
            darkMode: "class",
            theme: {
              extend: {
                colors: {
                  "primary": "#E85D04", // Muted Orange for CTA
                  "background-light": "#0d1b2a", // Dark Blue for background
                  "background-dark": "#0d1b2a", // Same for dark mode as per request
                  "input-bg": "rgba(241, 250, 238, 0.1)",
                  "input-border": "rgba(241, 250, 238, 0.2)",
                  "text-light": "#F1FAEE",
                  "text-muted": "#A8DADC",
                },
                fontFamily: {
                  "display": ["Public Sans", "sans-serif"]
                },
                borderRadius: {"DEFAULT": "0.25rem", "lg": "0.5rem", "xl": "0.75rem", "full": "9999px"},
              },
            },
          }
        </script>
    <style>
          .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
            font-size: 24px;
          }
        </style>
    <style>
        body {
          min-height: max(884px, 100dvh);
        }
      </style>
</head>
<body class="font-display bg-gradient-to-br from-background-light to-[#1B4332]">
<div class="relative flex h-auto min-h-screen w-full flex-col items-center justify-center bg-background-light/0 group/design-root overflow-x-hidden p-4">
<div class="w-full max-w-sm flex flex-col items-center">
<!-- Logo -->
<div class="flex items-center justify-center mb-6">
<svg class="h-12 w-12 text-primary" fill="none" stroke="currentColor" stroke-width="1.5" viewbox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
<path d="M19.5 14.25v-2.625a3.375 3.375 0 0 0-3.375-3.375h-1.5A1.125 1.125 0 0 1 13.5 7.125v-1.5a3.375 3.375 0 0 0-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 0 0-9-9Z" stroke-linecap="round" stroke-linejoin="round"></path>
</svg>
<span class="text-text-light text-2xl font-bold ml-3">SPM Tracker</span>
</div>
<!-- Headline and Body Text -->
<h1 class="text-text-light tracking-light text-[32px] font-bold leading-tight px-4 text-center pb-3 pt-6">Buat Akun Baru</h1>
<p class="text-text-muted text-base font-normal leading-normal pb-3 pt-1 px-4 text-center">Bergabunglah dengan SPM Tracker untuk mengelola SPM Anda.</p>
<div class="w-full flex flex-col gap-4 mt-8">
<!-- Full Name TextField -->
<div class="flex max-w-full flex-wrap items-end gap-4">
<label class="flex flex-col min-w-40 flex-1">
<p class="text-text-light text-base font-medium leading-normal pb-2">Nama Lengkap</p>
<div class="relative flex w-full items-center">
<span class="material-symbols-outlined absolute left-3 text-text-muted pointer-events-none">person</span>
<input class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-text-light focus:outline-0 focus:ring-2 ring-inset focus:ring-primary border border-input-border bg-input-bg h-14 placeholder:text-text-muted p-[15px] pl-12 text-base font-normal leading-normal" placeholder="Masukkan nama lengkap Anda" value=""/>
</div>
</label>
</div>
<!-- Email TextField -->
<div class="flex max-w-full flex-wrap items-end gap-4">
<label class="flex flex-col min-w-40 flex-1">
<p class="text-text-light text-base font-medium leading-normal pb-2">Email</p>
<div class="relative flex w-full items-center">
<span class="material-symbols-outlined absolute left-3 text-text-muted pointer-events-none">email</span>
<input class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-text-light focus:outline-0 focus:ring-2 ring-inset focus:ring-primary border border-input-border bg-input-bg h-14 placeholder:text-text-muted p-[15px] pl-12 text-base font-normal leading-normal" placeholder="Masukkan email Anda" type="email" value=""/>
</div>
</label>
</div>
<!-- Password TextField -->
<div class="flex max-w-full flex-wrap items-end gap-4">
<label class="flex flex-col min-w-40 flex-1">
<p class="text-text-light text-base font-medium leading-normal pb-2">Password</p>
<div class="relative flex w-full items-center">
<span class="material-symbols-outlined absolute left-3 text-text-muted pointer-events-none">lock</span>
<input class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-text-light focus:outline-0 focus:ring-2 ring-inset focus:ring-primary border border-input-border bg-input-bg h-14 placeholder:text-text-muted p-[15px] pl-12 pr-12 text-base font-normal leading-normal" placeholder="Buat kata sandi Anda" type="password" value=""/>
<button class="absolute right-0 h-14 w-12 flex items-center justify-center text-text-muted">
<span class="material-symbols-outlined">visibility_off</span>
</button>
</div>
</label>
</div>
<!-- Confirm Password TextField -->
<div class="flex max-w-full flex-wrap items-end gap-4">
<label class="flex flex-col min-w-40 flex-1">
<p class="text-text-light text-base font-medium leading-normal pb-2">Konfirmasi Password</p>
<div class="relative flex w-full items-center">
<span class="material-symbols-outlined absolute left-3 text-text-muted pointer-events-none">lock</span>
<input class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg text-text-light focus:outline-0 focus:ring-2 ring-inset focus:ring-primary border border-input-border bg-input-bg h-14 placeholder:text-text-muted p-[15px] pl-12 pr-12 text-base font-normal leading-normal" placeholder="Konfirmasi kata sandi Anda" type="password" value=""/>
<button class="absolute right-0 h-14 w-12 flex items-center justify-center text-text-muted">
<span class="material-symbols-outlined">visibility_off</span>
</button>
</div>
</label>
</div>
</div>
<!-- Primary Button -->
<div class="w-full px-0 py-3 mt-4">
<button class="flex h-14 w-full items-center justify-center rounded-lg bg-primary px-6 text-base font-bold text-white shadow-sm transition-colors hover:bg-primary/90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary" onclick="window.location.href='{{ route('dashboard') }}';">Daftar</button>
</div>
<!-- Divider -->
<div class="flex w-full items-center gap-4 py-4">
<hr class="flex-1 border-t border-input-border"/>
<p class="text-text-muted text-sm font-normal">atau daftar dengan</p>
<hr class="flex-1 border-t border-input-border"/>
</div>
<!-- SSO Buttons -->
<div class="w-full flex flex-col gap-4">
<button class="flex h-14 w-full items-center justify-center gap-3 rounded-lg border border-input-border bg-input-bg px-6 text-base font-medium text-text-light shadow-sm transition-colors hover:bg-input-bg/80" onclick="window.location.href='{{ route('dashboard') }}';">
<img alt="Google logo" class="h-6 w-6" data-alt="Google logo" src="https://lh3.googleusercontent.com/aida-public/AB6AXuAmr2Y1OVv5OExW2LFw-qcJWsyvVSYEdHUui3tx2ZuW2I1v_RIT7K7LFNRvF3LQElhdXZCV1ff5JWa0p56YKOUotlNW4Q6fhPCNPRTQxAHcj-x0qCLA07SCXja6RgmfRyLoRBfiajyAVPdPrwBWguYD3ujl8F-ZzmO9FNoe24cCabPaRj9AUhDawFRz24Vvq2kqI0w6_yMKhi4S0z0V78kldqvNp5DrC4xB4eN2G-42xCjEXqY6BCUIqB-olQtbZbYXaJ2O9hrJTXQ"/>
                    Daftar dengan Google
                </button>
</div>
<!-- Login Link -->
<div class="mt-8 text-center">
<p class="text-text-muted text-base font-normal">Sudah punya akun? <a class="font-bold text-primary underline" href="{{ route('login') }}">Masuk disini</a></p>
</div>
</div>
</div>
</body>
</html>
