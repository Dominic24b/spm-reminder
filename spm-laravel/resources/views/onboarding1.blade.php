<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Onboarding SPM Tracker</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;700&amp;display=swap" rel="stylesheet"/>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet"/>
    <script>
        tailwind.config = {
          theme: {
            extend: {
              colors: {
                "primary": "#1173d4",
                "background-light": "#f6f7f8",
                "background-dark": "#101922",
                "onboarding-start": "#032833", // Dark teal/green-blue
                "onboarding-end": "#001220", // Dark blue
                "accent-yellow": "#FFD166", // Soft yellow
                "accent-orange": "#F9A826"
              },
              fontFamily: {
                "display": ["Public Sans", "sans-serif"]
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
          font-variation-settings:
            'FILL' 0,
            'wght' 400,
            'GRAD' 0,
            'opsz' 24
        }
        body {
            min-height: 100vh;
            min-height: 100dvh;
        }
        #splash:target ~ #onboarding,
        #onboarding-1:target ~ #onboarding #slide-1,
        #onboarding-2:target ~ #onboarding #slide-2,
        #onboarding-3:target ~ #onboarding #slide-3 {
            display: flex;
        }
        #splash:target ~ #splash {
            display: none;
        }
        #onboarding-1:target ~ #onboarding #pagination-1,
        #onboarding-2:target ~ #onboarding #pagination-2,
        #onboarding-3:target ~ #onboarding #pagination-3 {
           background-color: #F9A826;width: 1.5rem;}
      </style>
    <style>
        body {
          min-height: max(884px, 100dvh);
        }
      </style>
</head>
<body class="bg-onboarding-end font-display" style='font-family: "Public Sans", "Noto Sans", sans-serif;'>
<div class="relative flex min-h-screen w-full flex-col bg-gradient-to-br from-onboarding-start to-onboarding-end overflow-hidden">
    <a class="hidden" href="#onboarding-1" id="splash"></a>
    <a class="hidden" href="#onboarding-1" id="onboarding-1"></a>
    <a class="hidden" href="#onboarding-2" id="onboarding-2"></a>
    <a class="hidden" href="#onboarding-3" id="onboarding-3"></a>
    <div class="absolute inset-0 flex flex-col items-center justify-center bg-gradient-to-br from-onboarding-start to-onboarding-end p-8 text-white z-20" id="splash">
        <div class="flex flex-col items-center gap-4 text-center">
            <div class="bg-white/10 p-5 rounded-full">
                <div class="bg-white/20 p-4 rounded-full">
                    <span class="material-symbols-outlined text-accent-yellow text-7xl">
                      receipt_long
                    </span>
                </div>
            </div>
            <h1 class="text-4xl font-bold tracking-tight">SPM Tracker</h1>
            <p class="text-white/80">Pengelolaan Surat Perintah Membayar</p>
        </div>
        <a class="absolute bottom-10 animate-pulse text-white/70 text-sm" href="#onboarding-1">Ketuk untuk melanjutkan</a>
    </div>
    <div class="flex-1 flex-col p-6 hidden" id="onboarding">
        <div class="flex justify-end">
            <a class="text-white/70 hover:text-white font-medium py-2 px-4 rounded-lg transition-colors" href="{{ route('login') }}">
              Lewati
            </a>
        </div>
        <div class="flex-1 flex flex-col justify-center items-center gap-8 -mt-8">
            <div class="w-full flex-col items-center gap-8 text-center hidden" id="slide-1">
                <div class="flex w-full max-w-xs aspect-square items-center justify-center">
                    <span class="material-symbols-outlined text-white text-[160px]">event_available</span>
                </div>
                <div class="flex flex-col items-center gap-2">
                    <h1 class="text-white tracking-tight text-3xl font-bold leading-tight">Jangan Lagi Terlambat</h1>
                    <p class="text-white/80 text-base font-normal leading-normal max-w-sm">Proses SPM Anda tepat waktu dan hindari denda dengan sistem kami yang efisien.</p>
                </div>
            </div>
            <div class="w-full flex-col items-center gap-8 text-center hidden" id="slide-2">
                <div class="flex w-full max-w-xs aspect-square items-center justify-center">
                    <span class="material-symbols-outlined text-white text-[160px]">checklist_rtl</span>
                </div>
                <div class="flex flex-col items-center gap-2">
                    <h1 class="text-white tracking-tight text-3xl font-bold leading-tight">Panduan Otomatis</h1>
                    <p class="text-white/80 text-base font-normal leading-normal max-w-sm">Dapatkan panduan langkah-demi-langkah untuk memastikan semua dokumen lengkap.</p>
                </div>
            </div>
            <div class="w-full flex-col items-center gap-8 text-center hidden" id="slide-3">
                <div class="flex w-full max-w-xs aspect-square items-center justify-center">
                    <span class="material-symbols-outlined text-white text-[160px]">cloud_upload</span>
                </div>
                <div class="flex flex-col items-center gap-2">
                    <h1 class="text-white tracking-tight text-3xl font-bold leading-tight">Unggah Dokumen Sekali Klik</h1>
                    <p class="text-white/80 text-base font-normal leading-normal max-w-sm">Hemat waktu dengan mengunggah semua dokumen pendukung Anda dengan mudah.</p>
                </div>
            </div>
        </div>
        <div class="flex flex-col items-center gap-6">
            <div class="flex w-full flex-row items-center justify-center gap-2 py-5">
                <div class="h-2 w-2 rounded-full bg-white/30 transition-all" id="pagination-1"></div>
                <div class="h-2 w-2 rounded-full bg-white/30 transition-all" id="pagination-2"></div>
                <div class="h-2 w-2 rounded-full bg-white/30 transition-all" id="pagination-3"></div>
            </div>
            <div class="w-full relative h-16">
                <a class="peer/btn1 w-full absolute inset-0 bg-accent-orange text-onboarding-end text-lg font-bold py-4 px-6 rounded-xl hover:bg-opacity-90 transition-all flex items-center justify-center" href="#onboarding-2" id="btn-1">Selanjutnya</a>
                <a class="peer/btn2 w-full absolute inset-0 bg-accent-orange text-onboarding-end text-lg font-bold py-4 px-6 rounded-xl hover:bg-opacity-90 transition-all flex items-center justify-center" href="#onboarding-3" id="btn-2">Selanjutnya</a>
                <a class="peer/btn3 w-full absolute inset-0 bg-accent-orange text-onboarding-end text-lg font-bold py-4 px-6 rounded-xl hover:bg-opacity-90 transition-all flex items-center justify-center" href="{{ route('login') }}" id="btn-3">Mulai</a>
            </div>
            <style>#btn-1, #btn-2, #btn-3 { visibility: hidden; }
                #onboarding-1:target ~ #onboarding #btn-1,
                #onboarding-2:target ~ #onboarding #btn-2,
                #onboarding-3:target ~ #onboarding #btn-3 {
                    visibility: visible;
                }
            </style>
        </div>
    </div>
</div>
</body>
</html>
