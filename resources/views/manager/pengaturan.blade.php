@extends('layouts.manager')
 
 @section('title', 'Pengaturan Keamanan Akun')

@section('content')
<div x-data="{ 
    activeTab: 'profil',
    toastShow: false,
    toastMsg: '',
    avatarPreview: '{{ $user->foto_profil ?? '' }}', 
    showCropModal: false,
    showCameraModal: false,
    showPhotoOptions: false,
    cropperInstance: null,
    videoStream: null,

    init() {
        @if(session('success'))
            localStorage.removeItem('arutala_avatar');
            this.showToast('{{ session('success') }}');
        @endif
        @if(session('error'))
            this.showToast('{{ session('error') }}');
        @endif
    },
    showToast(msg) {
        this.toastMsg = msg;
        this.toastShow = true;
        setTimeout(() => { this.toastShow = false; }, 3500);
    },
    prosesPilihFile(event) {
        const file = event.target.files[0];
        if (file) { this.bukaMekanismeCrop(file); }
        this.showPhotoOptions = false;
    },
    async bukaKamera() {
        this.showPhotoOptions = false;
        this.showCameraModal = true;
        try {
            this.videoStream = await navigator.mediaDevices.getUserMedia({ 
                video: { width: { ideal: 640 }, height: { ideal: 640 }, aspectRatio: 1 } 
            });
            this.$nextTick(() => { document.getElementById('webcam-stream-area').srcObject = this.videoStream; });
        } catch (err) {
            this.showCameraModal = false;
            alert('Gagal mengakses kamera.');
        }
    },
    matikanStreamKamera() {
        if (this.videoStream) { this.videoStream.getTracks().forEach(track => track.stop()); this.videoStream = null; }
        this.showCameraModal = false;
    },
    tangkapFotoKamera() {
        const videoArea = document.getElementById('webcam-stream-area');
        const hiddenCanvas = document.getElementById('hidden-camera-canvas');
        const context = hiddenCanvas.getContext('2d');
        hiddenCanvas.width = videoArea.videoWidth || 480;
        hiddenCanvas.height = videoArea.videoHeight || 480;
        context.drawImage(videoArea, 0, 0, hiddenCanvas.width, hiddenCanvas.height);
        this.matikanStreamKamera();
        this.bukaMekanismeCrop(hiddenCanvas.toDataURL('image/jpeg'), true);
    },
    bukaMekanismeCrop(sumberGambar, isBase64 = false) {
        this.showCropModal = true;
        this.$nextTick(() => {
            const imageTarget = document.getElementById('crop-target-image');
            if (isBase64) { imageTarget.src = sumberGambar; this.jalankanCropperEngine(imageTarget); }
            else {
                const reader = new FileReader();
                reader.onload = (e) => { imageTarget.src = e.target.result; this.jalankanCropperEngine(imageTarget); };
                reader.readAsDataURL(sumberGambar);
            }
        });
    },
    jalankanCropperEngine(elemenGambar) {
        if (this.cropperInstance) { this.cropperInstance.destroy(); }
        this.cropperInstance = new Cropper(elemenGambar, { aspectRatio: 1, viewMode: 1, background: false, autoCropArea: 0.9 });
    },
    eksekusiPotongFoto() {
        if (this.cropperInstance) {
            const canvasResult = this.cropperInstance.getCroppedCanvas({ width: 200, height: 200 });
            this.avatarPreview = canvasResult.toDataURL('image/jpeg');
            document.getElementById('hidden-cropped-avatar').value = this.avatarPreview;
            const topbarImg = document.querySelector('header img');
            if(topbarImg) { topbarImg.src = this.avatarPreview; }
            this.cropperInstance.destroy(); this.cropperInstance = null; this.showCropModal = false;
            this.showToast('Foto berhasil dipotong! Klik Simpan Profil untuk merekam.');
        }
    },
    hapusFotoProfil() {
        this.avatarPreview = '';
        document.getElementById('hidden-cropped-avatar').value = 'HAPUS';
        this.showPhotoOptions = false;
        this.showToast('Foto profil dihapus! Klik Simpan Profil untuk mereset.');
    }
}">

    <div x-show="toastShow" x-transition class="fixed top-5 right-5 z-50 flex items-center w-full max-w-xs p-4 text-neutral-800 bg-white rounded-xl shadow-xl border border-neutral-100" x-cloak>
        <div class="inline-flex items-center justify-center flex-shrink-0 w-8 h-8 text-green-600 bg-green-50 rounded-lg"><i class="bi bi-check-circle-fill text-lg"></i></div>
        <div class="ml-3 text-sm font-semibold" x-text="toastMsg"></div>
        <button type="button" @click="toastShow = false" class="ml-auto text-neutral-400 hover:text-neutral-900"><i class="bi bi-x-lg"></i></button>
    </div>

    <div x-show="showCameraModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70" x-cloak>
        <div class="bg-white rounded-2xl max-w-md w-full shadow-2xl overflow-hidden border">
            <div class="px-5 py-4 bg-[#3E2723] text-white flex items-center justify-between"><h5 class="font-bold text-sm m-0 text-white"><i class="bi bi-camera mr-2"></i>Ambil Foto</h5><button type="button" @click="matikanStreamKamera()"><i class="bi bi-x-lg"></i></button></div>
            <div class="p-4 bg-neutral-900 aspect-square"><video id="webcam-stream-area" autoplay playsinline class="w-full h-full object-cover rounded-xl transform -scale-x-100"></video><canvas id="hidden-camera-canvas" class="hidden"></canvas></div>
            <div class="px-5 py-3.5 bg-neutral-50 border-t flex justify-between"><button type="button" @click="matikanStreamKamera()" class="px-4 py-2 bg-white border rounded-lg text-xs font-bold text-neutral-700">Batal</button><button type="button" @click="tangkapFotoKamera()" class="px-4 py-2 bg-arutalaGreen text-white rounded-lg text-xs font-bold shadow transition"><i class="bi bi-camera-fill me-1"></i> Jepret Foto</button></div>
        </div>
    </div>
    <div x-show="showCropModal" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/70" x-cloak>
        <div class="bg-white rounded-2xl max-w-md w-full shadow-2xl overflow-hidden border">
            <div class="px-5 py-4 bg-[#3E2723] text-white flex items-center justify-between"><h5 class="font-bold text-sm m-0 text-white"><i class="bi bi-crop mr-2"></i>Sesuaikan Ukuran</h5><button type="button" @click="showCropModal = false"><i class="bi bi-x-lg"></i></button></div>
            <div class="p-4 bg-neutral-800 flex justify-center items-center min-h-[250px]"><img id="crop-target-image" class="max-w-full block"></div>
            <div class="px-5 py-3.5 bg-neutral-50 border-t flex justify-end gap-2"><button type="button" @click="showCropModal = false" class="px-4 py-2 bg-white border rounded-lg text-xs font-bold text-neutral-700">Batal</button><button type="button" @click="eksekusiPotongFoto()" class="px-4 py-2 bg-arutalaGreen text-white rounded-lg text-xs font-bold shadow">Potong & Terapkan</button></div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start mt-2">
        <div class="lg:col-span-4 bg-white rounded-2xl shadow-sm border p-6 text-center relative">
            <div class="relative w-28 h-28 mx-auto mb-4 cursor-pointer" @click="showPhotoOptions = !showPhotoOptions">
                <template x-if="avatarPreview">
                    <img :src="avatarPreview" class="w-full h-full rounded-full object-cover shadow-md border-4 border-white">
                </template>
                <template x-if="!avatarPreview">
                    <div class="w-full h-full bg-arutalaGold text-neutral-900 rounded-full font-bold text-3xl flex items-center justify-center shadow-md border-4 border-white">MA</div>
                </template>
                <div class="absolute bottom-0 right-0 bg-arutalaGreen text-white w-8 h-8 rounded-full border-2 border-white shadow flex items-center justify-center"><i class="bi bi-camera-fill text-xs"></i></div>
            </div>

            <div class="absolute left-1/2 transform -translate-x-1/2 mt-1 w-52 bg-white rounded-xl shadow-xl border p-1.5 z-20 text-left" x-show="showPhotoOptions" @click.outside="showPhotoOptions = false" x-cloak>
                <button type="button" onclick="document.getElementById('hidden-file-input').click()" class="w-full flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-neutral-700 hover:bg-neutral-50 rounded-lg text-left"><i class="bi bi-folder2-open text-neutral-400 text-sm"></i> Pilih dari File Gawai</button>
                <button type="button" @click="bukaKamera()" class="w-full flex items-center gap-2.5 px-3 py-2 text-xs font-semibold text-neutral-700 hover:bg-neutral-50 rounded-lg text-left"><i class="bi bi-camera-fill text-neutral-400 text-sm"></i> Ambil Foto Langsung</button>
                <template x-if="avatarPreview">
                    <button type="button" @click="hapusFotoProfil()" class="w-full flex items-center gap-2.5 px-3 py-2 text-xs font-bold text-red-600 hover:bg-red-50 rounded-lg text-left border-t mt-1"><i class="bi bi-trash3-fill text-red-400"></i> Hapus Foto (Reset)</button>
                </template>
            </div>
            <input type="file" id="hidden-file-input" class="hidden" accept="image/*" @change="prosesPilihFile($event)">

            <h5 class="text-lg font-bold text-neutral-900 leading-tight">{{ auth()->user()->name ?? session('name') ?? 'Manager Arutala' }}</h5>
            <p class="text-xs text-neutral-400 mt-1 mb-4">manager@arutala.com</p>
            <div class="pt-4 border-t flex justify-center"><span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold bg-green-50 text-green-700 border border-green-200/60"><i class="bi bi-shield-lock-fill"></i> Hak Akses: Manager</span></div>
        </div>

        <div class="lg:col-span-8 bg-white rounded-2xl shadow-sm border overflow-hidden">
            <div class="flex border-b bg-neutral-50/50 px-4">
                <button @click="activeTab = 'profil'" :class="activeTab === 'profil' ? 'border-arutalaGreen text-arutalaGreen font-bold' : 'border-transparent text-neutral-500 hover:text-neutral-800'" class="px-4 py-3.5 text-xs md:text-sm border-b-2 font-medium focus:outline-none flex items-center gap-2"><i class="bi bi-person-vcard-fill"></i> Profil Saya</button>
                <button @click="activeTab = 'keamanan'" :class="activeTab === 'keamanan' ? 'border-arutalaGreen text-arutalaGreen font-bold' : 'border-transparent text-neutral-500 hover:text-neutral-800'" class="px-4 py-3.5 text-xs md:text-sm border-b-2 font-medium focus:outline-none flex items-center gap-2"><i class="bi bi-shield-lock"></i> Keamanan</button>
                <button @click="activeTab = 'sesi'" :class="activeTab === 'sesi' ? 'border-arutalaGreen text-arutalaGreen font-bold' : 'border-transparent text-neutral-500 hover:text-neutral-800'" class="px-4 py-3.5 text-xs md:text-sm border-b-2 font-medium focus:outline-none flex items-center gap-2"><i class="bi bi-phone-vibrate"></i> Sesi & Notifikasi</button>
            </div>

            <div class="p-6">
                <!-- ----------------------------------------------------------- -->
                <!-- 🎯 TAB 1: PROFIL SAYA (VERSI FINAL + 4 KOREKSI UI/UX EXPERT) -->
                <!-- ----------------------------------------------------------- -->
                <div x-show="activeTab === 'profil'" x-transition:enter.opacity.duration.200ms>
                    <h6 class="text-sm font-bold text-neutral-800 mb-4 flex items-center gap-1.5"><i class="bi bi-info-circle text-neutral-400"></i> Informasi Data Diri</h6>
                    
                    <!-- 💡 INTEGRASI POIN 4: Wrapper Alpine.js untuk Unsaved Changes Guard -->
                    <div x-data="{
                        name: '{{ old('name', auth()->user()->name ?? '') }}',
                        username: '{{ old('username', auth()->user()->username ?? session('username') ?? '') }}',
                        phone: '{{ old('phone', auth()->user()->phone ?? '') }}',
                        originalName: '{{ auth()->user()->name ?? '' }}',
                        originalUsername: '{{ auth()->user()->username ?? '' }}',
                        originalPhone: '{{ auth()->user()->phone ?? '' }}',
                        usernameError: false,
                        isSubmittingProfil: false,

                        init() {
                            // Deteksi proteksi penutupan tab / reload browser
                            window.addEventListener('beforeunload', (e) => {
                                if (this.isDirty() && !this.isSubmittingProfil) {
                                    e.preventDefault();
                                    e.returnValue = '';
                                }
                            });

                            // Deteksi proteksi klik link internal / sidebar menu
                            document.querySelectorAll('a').forEach(link => {
                                link.addEventListener('click', (e) => {
                                    let href = link.getAttribute('href');
                                    if (!href || href === '#' || href.startsWith('javascript:')) return;
                                    
                                    if (this.isDirty() && !this.isSubmittingProfil) {
                                        const konfirmasi = confirm('Apakah Anda yakin ingin meninggalkan halaman ini? Perubahan data profil yang Anda ketik belum disimpan.');
                                        if (!konfirmasi) {
                                            e.preventDefault();
                                        }
                                    }
                                });
                            });
                        },

                        isDirty() {
                            let inputAvatar = document.getElementById('hidden-cropped-avatar');
                            let avatarBerubah = inputAvatar ? (inputAvatar.value !== '') : false;

                            return this.name !== this.originalName || 
                                   this.username !== this.originalUsername || 
                                   this.phone !== this.originalPhone ||
                                   avatarBerubah;
                        },

                        validateUsername() {
                            if (this.username.includes(' ')) {
                                this.username = this.username.replace(/\s/g, '');
                                this.usernameError = true;
                            } else {
                                const regexFormat = /^[a-zA-Z0-9_]*$/;
                                this.usernameError = !regexFormat.test(this.username);
                            }
                        }
                    }">
                        <!-- 💡 INTEGRASI POIN 3: Form handling submit state pemuatan -->
                        <form action="{{ route('manager.profile.update') }}" method="POST" class="space-y-4" @submit="isSubmittingProfil = true">
                        @csrf
                            <input type="hidden" name="avatar_base64" id="hidden-cropped-avatar">
                            
                            <!-- INPUT NAMA LENGKAP -->
                            <div>
                                <label class="block text-xs font-bold text-neutral-700 mb-1.5">Nama Lengkap</label>
                                <div class="relative flex items-center">
                                    <span class="absolute left-3.5 text-neutral-400"><i class="bi bi-person-fill"></i></span>
                                    <input type="text" 
                                           name="name" 
                                           x-model="name"
                                           class="w-full text-sm border border-neutral-300 rounded-lg pl-10 pr-3.5 py-2.5 outline-none bg-white focus:border-arutalaGreen focus:ring-1 focus:ring-green-100" 
                                           placeholder="Contoh: Manager Rejo" 
                                           required>
                                </div>
                                @error('name')
                                    <div class="text-red-600 text-[11px] font-bold mt-1.5 flex items-center gap-1">
                                        <i class="bi bi-exclamation-circle-fill"></i>
                                        <span>{{ $message }}</span>
                                    </div>
                                @enderror
                            </div>

                            <!-- INPUT USERNAME -->
                            <div>
                                <label class="block text-xs font-bold text-neutral-700 mb-1.5">Username Akun (Untuk Login)</label>
                                <div class="relative flex items-center">
                                    <span class="absolute left-3.5 text-neutral-400"><i class="bi bi-person-badge-fill"></i></span>
                                    <input type="text" 
                                           name="username" 
                                           x-model="username"
                                           @input="validateUsername()"
                                           pattern="^[a-zA-Z0-9_]+$"
                                           :class="usernameError ? 'border-red-500 focus:border-red-500 focus:ring-red-100' : 'border-neutral-300 focus:border-arutalaGreen focus:ring-green-100'"
                                           class="w-full text-sm border rounded-lg pl-10 pr-3.5 py-2.5 outline-none transition bg-white" 
                                           placeholder="Contoh: manager_zaki"
                                           required>
                                </div>

                                <!-- 💡 INTEGRASI POIN 2: Helper Text Panduan Karakter Username -->
                                <p class="text-[11px] text-neutral-400/90 mt-1.5 flex items-center gap-1.5 font-medium">
                                    <i class="bi bi-info-circle text-neutral-400 text-xs"></i>
                                    <span>Username hanya boleh menggunakan huruf, angka, atau underscore tanpa spasi.</span>
                                </p>

                                <div x-show="usernameError" x-transition class="text-red-500 text-[11px] font-bold mt-1.5 flex items-center gap-1" x-cloak>
                                    <i class="bi bi-exclamation-circle-fill"></i>
                                    <span>Username tidak boleh mengandung spasi atau simbol khusus! (Hanya huruf, angka, & _)</span>
                                </div>

                                @error('username')
                                    <div class="text-red-600 text-[11px] font-bold mt-1.5 flex items-center gap-1">
                                        <i class="bi bi-shield-slash-fill"></i>
                                        <span>{{ $message }}</span>
                                    </div>
                                @enderror

                                <!-- COMPONENT SECURITY: Password Verification saat Ganti Username -->
                                <div x-show="username !== originalUsername" x-transition class="mt-3.5 bg-amber-50 border border-amber-200/80 p-4 rounded-xl shadow-sm" x-cloak>
                                    <label class="block text-[11px] font-bold text-amber-800 mb-1.5 flex items-center gap-1.5">
                                        <i class="bi bi-shield-lock-fill text-amber-600 text-xs"></i> 
                                        Syarat Keamanan: Verifikasi Password Akun
                                    </label>
                                    <div class="relative flex items-center">
                                        <span class="absolute left-3.5 text-amber-500"><i class="bi bi-key-fill text-xs"></i></span>
                                        <input type="password" 
                                               name="password_verification" 
                                               class="w-full text-xs border border-amber-300 rounded-lg pl-9 pr-3.5 py-2 mt-0 outline-none bg-white focus:border-amber-500 focus:ring-1 focus:ring-amber-100" 
                                               placeholder="Masukkan password Anda saat ini untuk mengonfirmasi perubahan username">
                                    </div>
                                    <p class="text-[10px] text-amber-600 mt-1.5 font-medium">*Sistem mendeteksi Anda mencoba mengubah rute masuk (username) dasar.</p>
                                    
                                    @error('password_verification')
                                        <div class="text-red-600 text-[11px] font-bold mt-1.5 flex items-center gap-1">
                                            <i class="bi bi-exclamation-triangle-fill"></i>
                                            <span>{{ $message }}</span>
                                        </div>
                                    @enderror
                                </div>
                            </div>

                            <!-- INPUT NOMOR WHATSAPP -->
                            <div>
                                <label class="block text-xs font-bold text-neutral-700 mb-1.5">Nomor WhatsApp</label>
                                <div class="relative flex items-center">
                                    <span class="absolute left-3.5 text-neutral-400"><i class="bi bi-whatsapp"></i></span>
                                    <input type="tel" 
                                           name="phone" 
                                           x-model="phone"
                                           class="w-full text-sm border border-neutral-300 rounded-lg pl-10 pr-3.5 py-2.5 outline-none bg-white focus:border-arutalaGreen focus:ring-1 focus:ring-green-100" 
                                           placeholder="Contoh: 081234567890" 
                                           required>
                                </div>
                                @error('phone')
                                    <span class="text-xs text-red-500 font-semibold mt-1 block">{{ $message }}</span>
                                @enderror
                            </div>

                            <!-- 💡 INTEGRASI POIN 1: Pembeda Visual Jelas untuk Field Disabled (Email) -->
                            <div>
                                <label class="block text-xs font-bold text-neutral-400 mb-1.5">Alamat Email (Sistem Hak Akses)</label>
                                <div class="relative">
                                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 text-neutral-400"><i class="bi bi-envelope-fill text-xs"></i></span>
                                    <input type="email" value="manager@arutala.com" disabled class="w-full text-sm bg-neutral-100 text-neutral-400 border border-neutral-200/50 rounded-lg pl-10 pr-3.5 py-2.5 cursor-not-allowed font-medium opacity-75 shadow-inner">
                                </div>
                            </div>

                            <!-- 💡 INTEGRASI POIN 3: Tombol Simpan Profil dengan Animasi Spinner / Disabled State -->
                            <div class="mt-6 pt-4 border-t border-neutral-100 flex justify-end">
                                <button type="submit" 
                                        :disabled="isSubmittingProfil"
                                        :class="isSubmittingProfil ? 'bg-neutral-400 cursor-not-allowed opacity-80' : 'bg-arutalaGreen hover:bg-arutalaGreenHover'"
                                        class="text-white px-5 py-2.5 rounded-lg text-xs font-bold shadow-sm transition-all flex items-center gap-2">
                                    
                                    <!-- Kondisi Normal -->
                                    <span x-show="!isSubmittingProfil">Simpan Profil</span>
                                    
                                    <!-- Kondisi Loading Pemuatan -->
                                    <span x-show="isSubmittingProfil" class="flex items-center gap-2" x-cloak>
                                        <svg class="animate-spin h-3.5 w-3.5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        <span>Menyimpan...</span>
                                    </span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- -------------------------------------- -->
                <!-- TAB 2: KEAMANAN PASSWORD               -->
                <!-- -------------------------------------- -->
                <div x-show="activeTab === 'keamanan'" x-cloak x-transition:enter.opacity.duration.200ms
x-data="{ 
    passLama: '', 
    passBaru: '', 
    passKonf: '', 
    showLama: false, 
    showBaru: false, 
    showKonf: false,
    
    get strength() {
        if (!this.passBaru) {
            return { score: 0, text: '', color: 'bg-neutral-100', textClass: 'text-neutral-400' };
        }
        if (this.passBaru.length < 6) {
            return { score: 1, text: 'Lemah (Kurang dari 6 karakter)', color: 'bg-red-500 w-1/3', textClass: 'text-red-500' };
        }
        const hasLowercase = /[a-z]/.test(this.passBaru);
        const hasUppercase = /[A-Z]/.test(this.passBaru);
        const hasNumbers   = /[0-9]/.test(this.passBaru);
        const hasSymbols   = /[^a-zA-Z0-9]/.test(this.passBaru);
        
        if (hasLowercase && !hasUppercase && !hasNumbers && !hasSymbols) {
            return { score: 1, text: 'Lemah (Hanya huruf kecil saja)', color: 'bg-red-500 w-1/3', textClass: 'text-red-500' };
        }
        if (hasLowercase && hasUppercase && (hasNumbers || hasSymbols)) {
            return { score: 3, text: 'Sangat Kuat (Aman)', color: 'bg-green-600 w-full', textClass: 'text-green-600' };
        }
        return { score: 2, text: 'Sedang', color: 'bg-amber-500 w-2/3', textClass: 'text-amber-500' };
    }
}">
                    <form action="{{ route('manager.password.update') }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold text-neutral-700 mb-1.5">Password Saat Ini (Lama)</label>
                            <div class="relative flex items-center">
                                <span class="absolute left-3.5 text-neutral-400"><i class="bi bi-lock-fill"></i></span>
                                <input :type="showLama ? 'text' : 'password'" name="old_password" x-model="passLama" required class="w-full text-sm border border-neutral-300 rounded-lg pl-10 pr-10 py-2.5 outline-none focus:border-arutalaGreen focus:ring-1 focus:ring-green-100" placeholder="Masukkan password lama">
                                <button type="button" @click="showLama = !showLama" class="absolute right-3 text-neutral-400"><i class="bi" :class="showLama ? 'bi-eye' : 'bi-eye-slash'"></i></button>
                            </div>
                            @error('old_password')
                                <span class="text-xs text-red-500 font-semibold mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-neutral-700 mb-1.5">Password Baru</label>
                            <div class="relative flex items-center">
                                <span class="absolute left-3.5 text-neutral-400"><i class="bi bi-shield-plus"></i></span>
                                <input :type="showBaru ? 'text' : 'password'" name="new_password" x-model="passBaru" required class="w-full text-sm border border-neutral-300 rounded-lg pl-10 pr-10 py-2.5 outline-none focus:border-arutalaGreen focus:ring-1 focus:ring-green-100" placeholder="Minimal 6 karakter">
                                <button type="button" @click="showBaru = !showBaru" class="absolute right-3 text-neutral-400"><i class="bi" :class="showBaru ? 'bi-eye' : 'bi-eye-slash'"></i></button>
                            </div>
                            <div class="mt-2.5" x-show="passBaru.length > 0">
                                <div class="flex h-1.5 w-full bg-neutral-100 rounded-full overflow-hidden"><div class="h-full transition-all duration-300" :class="strength.color"></div></div>
                                <span class="text-[11px] font-bold block mt-1" :class="strength.textClass">Indikator: <span x-text="strength.text"></span></span>
                            </div>
                            @error('new_password')
                                <span class="text-xs text-red-500 font-semibold mt-1 block">{{ $message }}</span>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-neutral-700 mb-1.5">Ulangi Password Baru</label>
                            <div class="relative flex items-center">
                                <span class="absolute left-3.5 text-neutral-400"><i class="bi bi-shield-check"></i></span>
                                <input :type="showKonf ? 'text' : 'password'" name="new_password_confirmation" x-model="passKonf" required class="w-full text-sm border border-neutral-300 rounded-lg pl-10 pr-10 py-2.5 outline-none focus:border-arutalaGreen focus:ring-1 focus:ring-green-100" placeholder="Konfirmasi password baru">
                                <button type="button" @click="showKonf = !showKonf" class="absolute right-3 text-neutral-400"><i class="bi" :class="showKonf ? 'bi-eye' : 'bi-eye-slash'"></i></button>
                            </div>
                        </div>
                        <div class="mt-6 pt-4 border-t flex justify-end gap-2">
                            <button type="reset" class="px-4 py-2 bg-neutral-100 border rounded-lg text-xs font-bold text-neutral-700">Batal</button>
                            <button type="submit" class="px-4 py-2 bg-arutalaGreen text-white rounded-lg text-xs font-bold shadow-sm">Simpan Perubahan</button>
                        </div>
                    </form>
                </div>

                <!-- -------------------------------------- -->
                <!-- TAB 3: SESI & NOTIFIKASI               -->
                <!-- -------------------------------------- -->
                <div x-show="activeTab === 'sesi'" x-cloak x-transition:enter.opacity.duration.200ms x-data="{ autoNotif: true, thresholdValue: '5' }">
                    <div class="mb-6">
                        <h6 class="text-sm font-bold text-neutral-800 mb-3 flex items-center gap-1.5"><i class="bi bi-bell"></i> Notifikasi Sistem Kafe</h6>
                        <div class="flex items-center justify-between bg-neutral-50 p-4 rounded-xl border border-neutral-200/60">
                            <div class="flex-grow pr-4">
                                <span class="text-xs font-semibold text-neutral-800 block">Peringatan Stok Menipis</span>
                                <div class="flex items-center gap-1.5 mt-1.5 flex-wrap text-neutral-500 text-[11px]">
                                    <span>Kirim notifikasi otomatis saat stok bahan baku kritis di bawah</span>
                                    <div class="inline-flex items-center bg-white border rounded-md px-1.5 py-0.5 shadow-sm">
                                        <input type="number" x-model="thresholdValue" @input.debounce.800ms="showToast('Batas kritis diubah ke ' + thresholdValue + ' kg!')" class="w-10 text-center text-xs font-bold text-neutral-800 border-0 outline-none p-0 focus:ring-0" min="1" max="99">
                                        <span class="text-neutral-400 font-semibold pl-0.5">kg</span>
                                    </div>
                                    <span>di halaman dashboard utama.</span>
                                </div>
                            </div>
                            <button type="button" @click="autoNotif = !autoNotif; showToast('Preferensi berhasil diperbarui')" :class="autoNotif ? 'bg-arutalaGreen' : 'bg-neutral-200'" class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:outline-none"><span :class="autoNotif ? 'translate-x-5' : 'translate-x-0'" class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow transition"></span></button>
                        </div>
                    </div>

                    <div>
                        <div class="flex items-center justify-between mb-3 flex-wrap gap-2">
                            <h6 class="text-sm font-bold text-neutral-800 flex items-center gap-1.5"><i class="bi bi-laptop"></i> Daftar Sesi Log In Perangkat</h6>
                            <button type="button" @click="showToast('Sesi perangkat lain dikeluarkan massal!')" class="px-3 py-1.5 bg-red-50 hover:bg-red-100 border border-red-200 rounded-lg text-[11px] font-bold text-red-700 transition flex items-center gap-1"><i class="bi bi-shield-x"></i> Keluarkan dari Semua Perangkat Lain</button>
                        </div>
                        <div class="divide-y divide-neutral-100 border rounded-xl overflow-hidden shadow-sm">
                            <div class="flex justify-between items-center p-3.5 bg-white">
                                <div class="flex items-center gap-3">
                                    <div class="text-neutral-400 text-xl"><i class="bi bi-laptop-fill"></i></div>
                                    <div>
                                        <span class="text-xs font-bold text-neutral-800 flex items-center gap-2">MacBook Air (Google Chrome) <span class="bg-green-100 text-green-700 text-[9px] px-2 py-0.5 rounded-full font-bold">Sesi Ini</span></span>
                                        <small class="text-neutral-400 text-[10px] block mt-0.5">Cimahi, Indonesia &bull; IP: 127.0.0.1</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection