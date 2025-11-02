<!DOCTYPE html>
<html class="light" lang="en">
<head>
    <meta charset="utf-8"/>
    <meta content="width=device-width, initial-scale=1.0" name="viewport"/>
    <title>Create New SPM</title>
    <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
    <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@400;500;700&amp;display=swap" rel="stylesheet"/>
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
        </style>
    <style>
        body {
          min-height: max(884px, 100dvh);
        }
      </style>
</head>
<body class="bg-background-light dark:bg-background-dark font-display">
<div class="relative flex min-h-screen w-full flex-col group/design-root">
<!-- Top App Bar -->
<header class="sticky top-0 z-10 flex h-16 items-center border-b border-slate-200/80 dark:border-slate-800/80 bg-background-light/80 dark:bg-background-dark/80 backdrop-blur-sm px-4">
<a class="flex size-10 shrink-0 items-center justify-center rounded-full text-slate-700 dark:text-slate-300" href="{{ route('select-type') }}">
<span class="material-symbols-outlined text-2xl">arrow_back</span>
</a>
<h1 class="text-lg font-bold text-slate-900 dark:text-slate-100 flex-1 text-center pr-10">Create New SPM</h1>
</header>
<!-- Main Content -->
<main class="flex-1 pb-32 px-4">
<div class="flex flex-col gap-6 pt-6">
<!-- Section: SPM Details -->
<section>
<h2 class="text-lg font-bold text-slate-900 dark:text-slate-100 mb-4">SPM Details</h2>
<div class="flex flex-col gap-4 rounded-xl bg-white dark:bg-slate-900 p-4 shadow-sm">
<!-- Judul SPM -->
<label class="flex flex-col">
<p class="text-base font-medium leading-normal pb-2 text-slate-800 dark:text-slate-200">Judul SPM</p>
<input class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg border border-slate-300 dark:border-slate-700 bg-background-light dark:bg-slate-800 h-14 p-4 text-base font-normal text-slate-900 dark:text-slate-100 placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:border-primary focus:ring-primary/20 focus:ring-2" placeholder="Enter SPM title..." value=""/>
</label>
<!-- Date Pickers -->
<div class="grid grid-cols-2 gap-4">
<label class="flex flex-col">
<p class="text-base font-medium leading-normal pb-2 text-slate-800 dark:text-slate-200">Tanggal Mulai</p>
<div class="relative">
<input class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg border border-slate-300 dark:border-slate-700 bg-background-light dark:bg-slate-800 h-14 p-4 text-base font-normal text-slate-900 dark:text-slate-100 placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:border-primary focus:ring-primary/20 focus:ring-2" placeholder="Select start date..." value=""/>
<span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-slate-500 pointer-events-none">calendar_today</span>
</div>
</label>
<label class="flex flex-col">
<p class="text-base font-medium leading-normal pb-2 text-slate-800 dark:text-slate-200">Tanggal Akhir</p>
<div class="relative">
<input class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg border border-slate-300 dark:border-slate-700 bg-background-light dark:bg-slate-800 h-14 p-4 text-base font-normal text-slate-900 dark:text-slate-100 placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:border-primary focus:ring-primary/20 focus:ring-2" placeholder="Select end date..." value=""/>
<span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-slate-500 pointer-events-none">calendar_today</span>
</div>
</label>
</div>
<!-- Total Anggaran -->
<label class="flex flex-col">
<p class="text-base font-medium leading-normal pb-2 text-slate-800 dark:text-slate-200">Total Anggaran</p>
<div class="relative">
<span class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-500 font-medium">IDR</span>
<input class="form-input flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg border border-slate-300 dark:border-slate-700 bg-background-light dark:bg-slate-800 h-14 pl-14 p-4 text-base font-normal text-slate-900 dark:text-slate-100 placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:border-primary focus:ring-primary/20 focus:ring-2" placeholder="0" value=""/>
</div>
</label>
<!-- Assign to Staff -->
<label class="flex flex-col">
<p class="text-base font-medium leading-normal pb-2 text-slate-800 dark:text-slate-200">Assign to Staff <span class="text-slate-500 font-normal">(Optional)</span></p>
<div class="relative">
<select class="form-select appearance-none flex w-full min-w-0 flex-1 resize-none overflow-hidden rounded-lg border border-slate-300 dark:border-slate-700 bg-background-light dark:bg-slate-800 h-14 p-4 text-base font-normal text-slate-900 dark:text-slate-100 focus:border-primary focus:ring-primary/20 focus:ring-2">
<option disabled="" selected="" value="">Search and select staff...</option>
<option>Budi Santoso</option>
<option>Citra Lestari</option>
<option>Dewi Anggraini</option>
</select>
<span class="material-symbols-outlined absolute right-3 top-1/2 -translate-y-1/2 text-slate-500 pointer-events-none">expand_more</span>
</div>
</label>
<!-- Deskripsi Singkat -->
<label class="flex flex-col">
<p class="text-base font-medium leading-normal pb-2 text-slate-800 dark:text-slate-200">Deskripsi Singkat</p>
<textarea class="form-textarea flex w-full min-w-0 flex-1 resize-y overflow-hidden rounded-lg border border-slate-300 dark:border-slate-700 bg-background-light dark:bg-slate-800 min-h-[120px] p-4 text-base font-normal text-slate-900 dark:text-slate-100 placeholder:text-slate-400 dark:placeholder:text-slate-500 focus:border-primary focus:ring-primary/20 focus:ring-2" placeholder="Provide a brief description..."></textarea>
</label>
</div>
</section>
</div>
</main>
<!-- Bottom Action Bar -->
<footer class="fixed bottom-0 left-0 right-0 z-10 bg-white/80 dark:bg-slate-900/80 backdrop-blur-sm p-4 border-t border-slate-200/80 dark:border-slate-800/80">
<a class="flex h-14 w-full items-center justify-center rounded-xl bg-primary px-6 text-base font-medium text-white shadow-sm transition-colors hover:bg-primary/90 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary text-center" href="{{ route('upload-documents') }}">Submit SPM</a>
</footer>
</div>
</body>
</html>
