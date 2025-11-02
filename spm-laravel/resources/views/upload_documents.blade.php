<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Unggah Dokumen - SPM Tracker</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    },
                    colors: {
                        primary: '#1e40af',
                        secondary: '#64748b',
                        accent: '#f59e0b',
                        success: '#10b981',
                        warning: '#f59e0b',
                        error: '#ef4444',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <header class="bg-white shadow-sm border-b">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-4">
                    <button onclick="window.history.back()" class="p-2 hover:bg-gray-100 rounded-lg transition-colors">
                        <span class="material-icons text-gray-600">arrow_back</span>
                    </button>
                    <h1 class="text-xl font-semibold text-gray-900">Unggah Dokumen</h1>
                </div>
                <div class="flex items-center space-x-2">
                    <span class="text-sm text-gray-600">Langkah 3 dari 3</span>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Progress Bar -->
        <div class="mb-8">
            <div class="flex items-center justify-between mb-2">
                <span class="text-sm font-medium text-gray-700">Progress</span>
                <span class="text-sm text-gray-500">100%</span>
            </div>
            <div class="w-full bg-gray-200 rounded-full h-2">
                <div class="bg-green-600 h-2 rounded-full" style="width: 100%"></div>
            </div>
        </div>

        <!-- Title -->
        <div class="text-center mb-8">
            <h2 class="text-2xl font-bold text-gray-900 mb-2">Unggah Dokumen Pendukung</h2>
            <p class="text-gray-600">Lengkapi dokumen yang diperlukan untuk melengkapi pengajuan SPM Anda</p>
        </div>

        <!-- Document Upload Section -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-6">Dokumen Wajib</h3>

            <div class="space-y-6">
                <!-- Surat Permohonan -->
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 hover:border-blue-400 transition-colors">
                    <div class="text-center">
                        <div class="mx-auto w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mb-4">
                            <span class="material-icons text-blue-600">description</span>
                        </div>
                        <h4 class="text-sm font-medium text-gray-900 mb-2">Surat Permohonan</h4>
                        <p class="text-xs text-gray-500 mb-4">Upload surat permohonan yang telah ditandatangani</p>
                        <input type="file" id="surat-permohonan" accept=".pdf,.doc,.docx" class="hidden" onchange="handleFileSelect(this, 'surat-permohonan')">
                        <label for="surat-permohonan" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700 cursor-pointer transition-colors">
                            <span class="material-icons mr-2 text-sm">upload</span>
                            Pilih File
                        </label>
                        <div id="surat-permohonan-preview" class="mt-4 hidden">
                            <div class="flex items-center justify-center space-x-2 text-sm text-green-600">
                                <span class="material-icons text-sm">check_circle</span>
                                <span>File berhasil dipilih</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Rincian Anggaran -->
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 hover:border-blue-400 transition-colors">
                    <div class="text-center">
                        <div class="mx-auto w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mb-4">
                            <span class="material-icons text-green-600">calculate</span>
                        </div>
                        <h4 class="text-sm font-medium text-gray-900 mb-2">Rincian Anggaran</h4>
                        <p class="text-xs text-gray-500 mb-4">Upload rincian anggaran atau RAB</p>
                        <input type="file" id="rincian-anggaran" accept=".pdf,.xls,.xlsx" class="hidden" onchange="handleFileSelect(this, 'rincian-anggaran')">
                        <label for="rincian-anggaran" class="inline-flex items-center px-4 py-2 bg-green-600 text-white text-sm font-medium rounded-lg hover:bg-green-700 cursor-pointer transition-colors">
                            <span class="material-icons mr-2 text-sm">upload</span>
                            Pilih File
                        </label>
                        <div id="rincian-anggaran-preview" class="mt-4 hidden">
                            <div class="flex items-center justify-center space-x-2 text-sm text-green-600">
                                <span class="material-icons text-sm">check_circle</span>
                                <span>File berhasil dipilih</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Dokumen Teknis -->
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 hover:border-blue-400 transition-colors">
                    <div class="text-center">
                        <div class="mx-auto w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mb-4">
                            <span class="material-icons text-purple-600">engineering</span>
                        </div>
                        <h4 class="text-sm font-medium text-gray-900 mb-2">Dokumen Teknis</h4>
                        <p class="text-xs text-gray-500 mb-4">Upload spesifikasi teknis atau TOR</p>
                        <input type="file" id="dokumen-teknis" accept=".pdf,.doc,.docx" class="hidden" onchange="handleFileSelect(this, 'dokumen-teknis')">
                        <label for="dokumen-teknis" class="inline-flex items-center px-4 py-2 bg-purple-600 text-white text-sm font-medium rounded-lg hover:bg-purple-700 cursor-pointer transition-colors">
                            <span class="material-icons mr-2 text-sm">upload</span>
                            Pilih File
                        </label>
                        <div id="dokumen-teknis-preview" class="mt-4 hidden">
                            <div class="flex items-center justify-center space-x-2 text-sm text-green-600">
                                <span class="material-icons text-sm">check_circle</span>
                                <span>File berhasil dipilih</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Optional Documents -->
        <div class="bg-gray-50 rounded-xl border border-gray-200 p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Dokumen Tambahan (Opsional)</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Gambar/Foto -->
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 hover:border-gray-400 transition-colors">
                    <div class="text-center">
                        <div class="mx-auto w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center mb-2">
                            <span class="material-icons text-gray-600 text-sm">image</span>
                        </div>
                        <h4 class="text-xs font-medium text-gray-900 mb-1">Gambar/Foto</h4>
                        <input type="file" id="gambar" accept=".jpg,.jpeg,.png" multiple class="hidden" onchange="handleFileSelect(this, 'gambar')">
                        <label for="gambar" class="text-xs text-blue-600 hover:text-blue-800 cursor-pointer underline">Upload gambar</label>
                    </div>
                </div>

                <!-- Dokumen Pendukung Lain -->
                <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 hover:border-gray-400 transition-colors">
                    <div class="text-center">
                        <div class="mx-auto w-8 h-8 bg-gray-100 rounded-full flex items-center justify-center mb-2">
                            <span class="material-icons text-gray-600 text-sm">attach_file</span>
                        </div>
                        <h4 class="text-xs font-medium text-gray-900 mb-1">Dokumen Lain</h4>
                        <input type="file" id="dokumen-lain" accept=".pdf,.doc,.docx,.xls,.xlsx" multiple class="hidden" onchange="handleFileSelect(this, 'dokumen-lain')">
                        <label for="dokumen-lain" class="text-xs text-blue-600 hover:text-blue-800 cursor-pointer underline">Upload dokumen</label>
                    </div>
                </div>
            </div>
        </div>

        <!-- Upload Status -->
        <div id="upload-status" class="hidden bg-green-50 border border-green-200 rounded-lg p-4 mb-6">
            <div class="flex items-center space-x-3">
                <span class="material-icons text-green-600">check_circle</span>
                <div>
                    <h4 class="text-sm font-semibold text-green-900">Dokumen Berhasil Diupload</h4>
                    <p class="text-sm text-green-700">Semua dokumen telah berhasil diupload dan siap untuk diproses.</p>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <button onclick="window.history.back()" class="px-6 py-3 border border-gray-300 text-gray-700 font-medium rounded-lg hover:bg-gray-50 transition-colors">
                Kembali
            </button>
            <button onclick="submitSPM()" class="px-6 py-3 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition-colors disabled:opacity-50 disabled:cursor-not-allowed" id="submit-btn">
                Ajukan SPM
            </button>
        </div>

        <!-- Help Section -->
        <div class="mt-8 bg-blue-50 border border-blue-200 rounded-lg p-6">
            <div class="flex items-start space-x-3">
                <div class="flex-shrink-0">
                    <span class="material-icons text-blue-600">info</span>
                </div>
                <div>
                    <h4 class="text-sm font-semibold text-blue-900 mb-2">Informasi Penting</h4>
                    <ul class="text-sm text-blue-700 space-y-1">
                        <li>• Pastikan semua dokumen dalam format yang benar (PDF, DOC, XLS)</li>
                        <li>• Ukuran file maksimal 10MB per dokumen</li>
                        <li>• Dokumen harus jelas dan mudah dibaca</li>
                        <li>• Pastikan semua tanda tangan telah lengkap</li>
                    </ul>
                </div>
            </div>
        </div>
    </main>

    <script>
        let uploadedFiles = {
            'surat-permohonan': false,
            'rincian-anggaran': false,
            'dokumen-teknis': false
        };

        function handleFileSelect(input, type) {
            const file = input.files[0];
            if (file) {
                // Validate file size (10MB max)
                if (file.size > 10 * 1024 * 1024) {
                    alert('Ukuran file tidak boleh lebih dari 10MB');
                    input.value = '';
                    return;
                }

                // Show preview
                const preview = document.getElementById(type + '-preview');
                preview.classList.remove('hidden');

                // Mark as uploaded
                uploadedFiles[type] = true;

                // Check if all required documents are uploaded
                checkRequiredDocuments();
            }
        }

        function checkRequiredDocuments() {
            const allUploaded = Object.values(uploadedFiles).every(uploaded => uploaded);

            const submitBtn = document.getElementById('submit-btn');
            if (allUploaded) {
                submitBtn.disabled = false;
                submitBtn.classList.remove('disabled:opacity-50', 'disabled:cursor-not-allowed');
            } else {
                submitBtn.disabled = true;
                submitBtn.classList.add('disabled:opacity-50', 'disabled:cursor-not-allowed');
            }
        }

        function submitSPM() {
            // Show success message
            const status = document.getElementById('upload-status');
            status.classList.remove('hidden');

            // Disable submit button
            const submitBtn = document.getElementById('submit-btn');
            submitBtn.disabled = true;
            submitBtn.textContent = 'Mengirim...';

            // Simulate submission (in real app, this would be an AJAX call)
            setTimeout(() => {
                submitBtn.textContent = 'SPM Berhasil Diajukan!';
                submitBtn.classList.remove('bg-blue-600', 'hover:bg-blue-700');
                submitBtn.classList.add('bg-green-600', 'hover:bg-green-700');

                // Redirect to dashboard after success
                setTimeout(() => {
                    window.location.href = '/dashboard';
                }, 2000);
            }, 2000);
        }

        // Initialize submit button as disabled
        document.addEventListener('DOMContentLoaded', function() {
            checkRequiredDocuments();
        });
    </script>
</body>
</html>
