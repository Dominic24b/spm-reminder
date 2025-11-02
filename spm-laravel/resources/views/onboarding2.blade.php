<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>SPM Tracker Onboarding</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;700&amp;display=swap" rel="stylesheet"/>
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
                  "onboarding-start": "#00334E",
                  "onboarding-end": "#021B3A",
                  "accent-orange": "#FFA500"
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
                font-variation-settings:
                'FILL' 0,
                'wght' 400,
                'GRAD' 0,
                'opsz' 24
            }
        </style>
    <style>
        body {
          min-height: max(884px, 100dvh);
        }
      </style>
</head>
<body class="bg-onboarding-start">
<div class="relative flex h-auto min-h-screen w-full flex-col bg-gradient-to-br from-onboarding-start to-onboarding-end group/design-root overflow-x-hidden font-display" style='font-family: "Public Sans", "Noto Sans", sans-serif;'>
<div class="flex flex-1 flex-col justify-between p-6">
<!-- Skip Button -->
<div class="flex justify-end">
    <a class="text-white/70 hover:text-white font-semibold py-2 px-4 rounded-lg transition-colors" href="{{ route('login') }}">
        Lewati
    </a>
</div>
<!-- Content Area -->
<div class="flex flex-col items-center gap-8">
<!-- Image/Illustration -->
<div class="flex w-full grow items-center justify-center">
<div class="w-full max-w-xs aspect-square flex items-center justify-center">
<span class="material-symbols-outlined text-white text-[160px]">
                        event_available
                    </span>
</div>
</div>
<!-- Text Content -->
<div class="flex flex-col items-center gap-2 text-center">
<h1 class="text-white tracking-tight text-3xl font-bold leading-tight">Jangan Lagi Terlambat</h1>
<p class="text-white/80 text-base font-normal leading-normal max-w-sm">Proses SPM Anda tepat waktu dan hindari denda mahal dengan sistem kami yang efisien.</p>
</div>
</div>
<!-- Footer Controls -->
<div class="flex flex-col items-center gap-6">
<!-- Page Indicators -->
<div class="flex w-full flex-row items-center justify-center gap-2 py-5">
<div class="h-2 w-6 rounded-full bg-accent-orange"></div>
<div class="h-2 w-2 rounded-full bg-white/30"></div>
<div class="h-2 w-2 rounded-full bg-white/30"></div>
</div>
<!-- Action Button -->
<a class="w-full bg-accent-orange text-onboarding-end text-lg font-bold py-4 px-6 rounded-xl hover:bg-opacity-90 transition-all text-center" href="{{ route('login') }}">
    Selanjutnya
</a>
</div>
</div>
</div>
</body>
</html>
