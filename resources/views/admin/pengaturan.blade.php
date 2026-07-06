@extends('layouts.admin')

@section('title', 'Pengaturan Akun Admin')

@section('content')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.js"></script>

<div x-data="adminSettingsEngine({
        name: '{{ $user->name ?? 'Manager Zaki' }}',
        username: '{{ $user->username ?? 'admin_zaki' }}',
        phone: '{{ $user->phone ?? '083816475439' }}',
        email: '{{ $user->email ?? 'admin@arutala.com' }}'
     })"
     @beforeunload.window="if (isFormDirty()) { $event.returnValue = 'Apakah Anda yakin ingin meninggalkan halaman ini? Perubahan belum disimpan.'; }"
     class="w-full tracking-normal"
     x-cloak>

    <div class="mb-5">
        <h2 class="text-2xl font-bold text-zinc-900">Pengaturan Akun Admin</h2>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <div class="lg:col-span-1">
            <div class="bg-white border border-zinc-200 rounded-xl p-6 text-center shadow-sm">
                <div class="relative inline-block mx-auto mb-4 w-32 h-32">
                    <img :src="avatarPreview || 'https://cdn-icons-png.flaticon.com/512/149/149071.png'" class="w-32 h-32 rounded-full object-cover shadow-inner border border-zinc-200">
                    <button type="button" @click="showOptionsModal = true" class="absolute bottom-0 right-0 w-9 h-9 bg-emerald-600 hover:bg-emerald-700 text-white rounded-full flex items-center justify-center border-4 border-white shadow transition-all"><i class="bi bi-camera-fill text-xs"></i></button>
                </div>
                <h5 class="text-base font-bold text-zinc-800 mb-1" x-text="form.name"></h5>
                <p class="text-zinc-400 text-xs mb-4" x-text="form.email"></p>
                <div class="inline-flex items-center gap-1.5 bg-emerald-50 border border-emerald-100 text-emerald-700 px-4 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider select-none"><i class="bi bi-shield-check"></i> Hak Akses: Admin</div>
            </div>
        </div>

        <div class="lg:col-span-2">
            <div class="bg-white border border-zinc-200 rounded-xl shadow-sm overflow-hidden">
                <div class="bg-slate-50 border-b border-zinc-200 flex p-2 gap-1">
                    <button type="button" @click="currentTab = 'profil'" :class="currentTab === 'profil' ? 'bg-[#007bff] text-white font-bold' : 'text-zinc-600 bg-white border border-zinc-200 hover:bg-slate-50'" class="px-5 py-2 rounded-lg text-xs transition-all"><i class="bi bi-person me-1"></i> Profil Saya</button>
                    <button type="button" @click="currentTab = 'keamanan'" :class="currentTab === 'keamanan' ? 'bg-[#007bff] text-white font-bold' : 'text-zinc-600 bg-white border border-zinc-200 hover:bg-slate-50'" class="px-5 py-2 rounded-lg text-xs transition-all"><i class="bi bi-shield-lock me-1"></i> Keamanan</button>
                    <button type="button" @click="currentTab = 'sesi'" :class="currentTab === 'sesi' ? 'bg-[#007bff] text-white font-bold' : 'text-zinc-600 bg-white border border-zinc-200 hover:bg-slate-50'" class="px-5 py-2 rounded-lg text-xs transition-all"><i class="bi bi-laptop me-1"></i> Sesi & Sistem</button>
                </div>
                
                <div class="p-6">
                    <div x-show="currentTab === 'profil'" class="space-y-4">
                        <form action="{{ route('admin.profile.update') }}" method="POST" @submit="isSubmitting = true">
                            @csrf
                            <input type="hidden" name="cropped_image_data" :value="avatarBase64">
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-zinc-700 font-semibold text-xs uppercase mb-1.5">Nama Lengkap</label>
                                    <input type="text" name="name" x-model="form.name" class="w-full px-4 py-2 border border-zinc-200 rounded-lg focus:outline-none focus:border-[#007bff] text-sm shadow-sm" required>
                                </div>
                                <div>
                                    <label class="block text-zinc-700 font-semibold text-xs uppercase mb-1.5">Username Akun</label>
                                    <input type="text" name="username" x-model="form.username" @input="sanitizeUsername" class="w-full px-4 py-2 border border-zinc-200 rounded-lg focus:outline-none focus:border-[#007bff] text-sm shadow-sm" required>
                                    <p class="text-zinc-400 text-[11px] mt-1.5">💡 Username hanya boleh menggunakan huruf, angka, atau underscore tanpa spasi.</p>
                                </div>
                                <div x-show="isUsernameModified()" x-collapse>
                                    <div class="p-4 bg-amber-50 border border-amber-200 rounded-xl space-y-1.5">
                                        <label class="block text-amber-900 font-bold text-xs uppercase"><i class="bi bi-exclamation-triangle-fill text-amber-600 me-1"></i> Konfirmasi Password Saat Ini</label>
                                        <input type="password" name="current_password_for_username" :required="isUsernameModified()" placeholder="Masukkan password admin aktif" class="w-full px-4 py-2 text-sm border border-amber-300 rounded-lg focus:outline-none bg-white">
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-zinc-700 font-semibold text-xs uppercase mb-1.5">Nomor WhatsApp</label>
                                    <input type="text" name="whatsapp" x-model="form.phone" class="w-full px-4 py-2 border border-zinc-200 rounded-lg focus:outline-none focus:border-[#007bff] text-sm shadow-sm" required>
                                </div>
                                <div>
                                    <label class="block text-zinc-400 font-semibold text-xs uppercase mb-1.5 select-none">Alamat Email (Locked)</label>
                                    <input type="email" :value="form.email" class="w-full px-4 py-2 bg-zinc-100 text-zinc-400 border border-zinc-200 rounded-lg cursor-not-allowed text-sm" readonly disabled>
                                </div>
                            </div>
                            <div class="flex justify-end mt-6">
                                <button type="submit" :disabled="isSubmitting" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-5 py-2.5 rounded-lg disabled:opacity-60 text-xs uppercase tracking-wide flex items-center gap-2 shadow-sm transition-all">
                                    <span x-show="isSubmitting" class="spinner-border spinner-border-sm"></span>
                                    <span x-text="isSubmitting ? 'Menyimpan...' : 'Simpan Profil'"></span>
                                </button>
                            </div>
                        </form>
                    </div>

                    <div x-show="currentTab === 'keamanan'" style="display: none;">
                        <form action="{{ route('admin.password.update') }}" method="POST">
                            @csrf
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-zinc-700 font-semibold text-xs uppercase mb-1.5">Password Lama</label>
                                    <div class="relative">
                                        <input :type="showPassLama ? 'text' : 'password'" name="password_lama" x-model="form.password_lama" class="w-full pl-4 pr-10 py-2 border border-zinc-200 rounded-lg focus:outline-none focus:border-[#007bff] text-sm shadow-sm">
                                        <button type="button" @click="showPassLama = !showPassLama" class="absolute inset-y-0 right-0 pr-3 flex items-center text-zinc-400"><i :class="showPassLama ? 'bi bi-eye' : 'bi bi-eye-slash'"></i></button>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-zinc-700 font-semibold text-xs uppercase mb-1.5">Password Baru</label>
                                    <div class="relative">
                                        <input :type="showPassBaru ? 'text' : 'password'" name="password_baru" x-model="form.password_baru" class="w-full pl-4 pr-10 py-2 border border-zinc-200 rounded-lg focus:outline-none focus:border-[#007bff] text-sm shadow-sm">
                                        <button type="button" @click="showPassBaru = !showPassBaru" class="absolute inset-y-0 right-0 pr-3 flex items-center text-zinc-400"><i :class="showPassBaru ? 'bi bi-eye' : 'bi bi-eye-slash'"></i></button>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-zinc-700 font-semibold text-xs uppercase mb-1.5">Ulangi Password Baru</label>
                                    <div class="relative">
                                        <input :type="showPassKonfirmasi ? 'text' : 'password'" name="konfirmasi_password" x-model="form.konfirmasi_password" class="w-full pl-4 pr-10 py-2 border border-zinc-200 rounded-lg focus:outline-none focus:border-[#007bff] text-sm shadow-sm">
                                        <button type="button" @click="showPassKonfirmasi = !showPassKonfirmasi" class="absolute inset-y-0 right-0 pr-3 flex items-center text-zinc-400"><i :class="showPassKonfirmasi ? 'bi bi-eye' : 'bi bi-eye-slash'"></i></button>
                                    </div>
                                </div>
                            </div>
                            <div class="flex justify-end gap-2 mt-6">
                                <button type="reset" @click="clearPasswordFields" class="bg-zinc-100 border border-zinc-200 text-zinc-700 font-bold px-5 py-2.5 rounded-lg text-xs uppercase">Batal</button>
                                <button type="submit" class="bg-emerald-600 hover:bg-emerald-700 text-white font-bold px-5 py-2.5 rounded-lg text-xs uppercase tracking-wide shadow-sm transition-all">Simpan Perubahan</button>
                            </div>
                        </form>
                    </div>

                    <div x-show="currentTab === 'sesi'" style="display: none;" class="space-y-4">
                        <div class="p-4 border border-zinc-200 rounded-lg bg-slate-50 flex items-center justify-between shadow-sm">
                            <div>
                                <strong class="text-zinc-800 block text-sm">Peringatan Stok Menipis</strong>
                                <small class="text-zinc-400 text-xs">Kirim notifikasi otomatis saat stok kritis di bawah 5 kg.</small>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" class="sr-only peer" checked>
                                <div class="w-11 h-6 bg-zinc-200 rounded-full peer peer-checked:after:translate-x-full peer-checked:bg-emerald-600 after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:rounded-full after:h-5 after:w-5 after:transition-all"></div>
                            </label>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div x-show="showOptionsModal" class="fixed inset-0 z-50 flex items-center justify-center p-4" style="display: none;">
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm" @click="showOptionsModal = false"></div>
        <div class="bg-white rounded-xl overflow-hidden shadow-2xl max-w-sm w-full border border-zinc-200 z-10">
            <div class="bg-emerald-600 text-white px-5 py-4 flex items-center justify-between">
                <h6 class="font-bold flex items-center gap-2 m-0 text-sm"><i class="bi bi-image"></i> Ganti Foto Profil</h6>
                <button type="button" @click="showOptionsModal = false" class="text-white/80"><i class="bi bi-x-lg"></i></button>
            </div>
            <div class="p-4 flex flex-col gap-2">
                <button type="button" @click="triggerGalleryWorkflow" class="w-full bg-slate-50 hover:bg-slate-100 border border-zinc-200 text-zinc-700 font-semibold py-2.5 px-4 rounded-lg text-left flex items-center gap-3 text-xs"><i class="bi bi-upload text-emerald-600"></i> Unggah dari Galeri</button>
                <button type="button" @click="activateWebcamFeed" class="w-full bg-slate-50 hover:bg-slate-100 border border-zinc-200 text-zinc-700 font-semibold py-2.5 px-4 rounded-lg text-left flex items-center gap-3 text-xs"><i class="bi bi-camera text-blue-600"></i> Ambil Foto Kamera</button>
                <button type="button" @click="triggerPhotoDeletion" class="w-full bg-slate-50 hover:bg-red-50 border border-zinc-200 text-red-600 font-semibold py-2.5 px-4 rounded-lg text-left flex items-center gap-3 text-xs"><i class="bi bi-trash"></i> Hapus Foto Sekarang</button>
                <input type="file" id="nativeFileInputProxy" accept="image/*" class="hidden" @change="captureGalleryFile">
            </div>
        </div>
    </div>

    <div x-show="showCameraModal" class="fixed inset-0 z-50 flex items-center justify-center p-4" style="display: none;">
        <div class="fixed inset-0 bg-slate-900/85 backdrop-blur-sm" @click="deactivateWebcamFeed"></div>
        <div class="bg-slate-900 rounded-xl overflow-hidden shadow-2xl max-w-md w-full p-5 border border-slate-800 z-10 text-center">
            <h6 class="text-white font-bold mb-4 text-sm"><i class="bi bi-camera-video text-emerald-500 me-1"></i> Kamera Live Arutala</h6>
            <div class="relative bg-black rounded-xl overflow-hidden aspect-square max-w-[260px] mx-auto mb-4">
                <video id="webcamTrackFeed" autoplay playsinline class="w-full h-full object-cover scale-x-[-1]"></video>
            </div>
            <div class="flex justify-center gap-2">
                <button type="button" @click="deactivateWebcamFeed" class="btn bg-zinc-800 text-white font-semibold px-4 py-1.5 rounded-lg text-xs">Batal</button>
                <button type="button" @click="executeShutterSnapshot" class="bg-emerald-600 text-white font-bold px-4 py-1.5 rounded-lg text-xs"><i class="bi bi-record-circle me-1"></i> Ambil Gambar</button>
            </div>
        </div>
    </div>

    <div x-show="showCropModal" class="fixed inset-0 z-50 flex items-center justify-center p-4" style="display: none;">
        <div class="fixed inset-0 bg-slate-900/80 backdrop-blur-sm" @click="killCropperEngine"></div>
        <div class="bg-white rounded-xl overflow-hidden shadow-2xl max-w-sm w-full p-5 z-10">
            <h6 class="text-zinc-800 font-bold text-center mb-4 text-sm"><i class="bi bi-crop text-emerald-600 me-1"></i> Sesuaikan Ukuran Foto</h6>
            <div class="bg-slate-50 rounded-lg overflow-hidden max-h-[240px] flex items-center justify-center mb-4 border border-zinc-200">
                <img id="imageCropperSourceAnchor" src="" class="max-w-full block">
            </div>
            <div class="flex justify-center gap-2">
                <button type="button" @click="killCropperEngine" class="bg-slate-100 text-zinc-700 font-semibold px-4 py-1.5 rounded-lg text-xs border">Batal</button>
                <button type="button" @click="saveCroppedImageOutput" class="bg-emerald-600 text-white font-bold px-4 py-1.5 rounded-lg text-xs"><i class="bi bi-check-lg me-1"></i> Potong & Simpan</button>
            </div>
        </div>
    </div>

</div>

<script>
    document.addEventListener('alpine:init', () => {
        Alpine.data('adminSettingsEngine', (initialData) => ({
            currentTab: 'profil',
            showOptionsModal: false,
            showCameraModal: false,
            showCropModal: false,
            showPassLama: false,
            showPassBaru: false,
            showPassKonfirmasi: false,
            originalUsername: initialData.username,
            form: {
                name: initialData.name,
                username: initialData.username,
                phone: initialData.phone,
                email: initialData.email,
                password_lama: '',
                password_baru: '',
                konfirmasi_password: ''
            },
            avatarPreview: '{{ $user->foto_profil ?? "" }}',
            avatarBase64: '',
            isSubmitting: false,
            cameraHardwareStream: null,
            cropperInstance: null,

            isFormDirty() {
                if (this.isSubmitting) return false;
                return this.form.name !== initialData.name || this.form.username !== initialData.username || this.form.phone !== initialData.phone || this.form.password_lama !== '' || this.form.password_baru !== '' || this.form.konfirmasi_password !== '' || this.avatarBase64 !== '';
            },
            isUsernameModified() { return this.form.username !== this.originalUsername; },
            sanitizeUsername() {
                let filtered = this.form.username.replace(/\s+/g, '_');
                this.form.username = filtered.replace(/[^a-zA-Z0-9_]/g, '');
            },
            clearPasswordFields() {
                this.form.password_lama = ''; this.form.password_baru = ''; this.form.konfirmasi_password = '';
                this.showPassLama = false; this.showPassBaru = false; this.showPassKonfirmasi = false;
            },
            triggerGalleryWorkflow() { this.showOptionsModal = false; document.getElementById('nativeFileInputProxy').click(); },
            captureGalleryFile(event) {
                const targetFiles = event.target.files;
                if (targetFiles && targetFiles[0]) {
                    const reader = new FileReader();
                    reader.onload = (e) => { this.launchCropperWorkspace(e.target.result); };
                    reader.readAsDataURL(targetFiles[0]);
                }
            },
            activateWebcamFeed() {
                this.showOptionsModal = false;
                navigator.mediaDevices.getUserMedia({ video: { width: 640, height: 640, facingMode: "user" } })
                    .then(stream => {
                        this.cameraHardwareStream = stream;
                        document.getElementById('webcamTrackFeed').srcObject = stream;
                        this.showCameraModal = true;
                    })
                    .catch(err => { alert("Gagal aktifkan webcam: " + err); });
            },
            deactivateWebcamFeed() {
                if (this.cameraHardwareStream) { this.cameraHardwareStream.getTracks().forEach(track => track.stop()); this.cameraHardwareStream = null; }
                this.showCameraModal = false;
            },
            executeShutterSnapshot() {
                const videoNode = document.getElementById('webcamTrackFeed');
                const canvasNode = document.getElementById('snapshotCaptureCanvas');
                canvasNode.width = videoNode.videoWidth; canvasNode.height = videoNode.videoHeight;
                const context2D = canvasNode.getContext('2d');
                context2D.translate(canvasNode.width, 0); context2D.scale(-1, 1);
                context2D.drawImage(videoNode, 0, 0, canvasNode.width, canvasNode.height);
                const snapshotBase64String = canvasNode.toDataURL('image/jpeg');
                this.deactivateWebcamFeed();
                setTimeout(() => { this.launchCropperWorkspace(snapshotBase64String); }, 150);
            },
            launchCropperWorkspace(imageRawSrc) {
                this.showCropModal = true;
                const targetImageDOM = document.getElementById('imageCropperSourceAnchor');
                targetImageDOM.src = imageRawSrc;
                if (this.cropperInstance) { this.cropperInstance.destroy(); }
                setTimeout(() => {
                    this.cropperInstance = new Cropper(targetImageDOM, { aspectRatio: 1, viewMode: 1, background: false, autoCropArea: 1, responsive: true });
                }, 150);
            },
            killCropperEngine() {
                if (this.cropperInstance) { this.cropperInstance.destroy(); this.cropperInstance = null; }
                this.showCropModal = false; document.getElementById('nativeFileInputProxy').value = '';
            },
            saveCroppedImageOutput() {
                if (this.cropperInstance) {
                    const canvasCroppedResult = this.cropperInstance.getCroppedCanvas({ width: 400, height: 400 });
                    const compiledBase64 = canvasCroppedResult.toDataURL('image/jpeg');
                    this.avatarPreview = compiledBase64; this.avatarBase64 = compiledBase64;
                    this.killCropperEngine();
                    this.isSubmitting = true;
                    this.$nextTick(() => {
                        const temporaryForm = document.createElement('form');
                        temporaryForm.method = 'POST';
                        temporaryForm.action = "{{ route('admin.foto.update') }}";
                        const tokenCSRF = document.createElement('input'); tokenCSRF.type = 'hidden'; tokenCSRF.name = '_token'; tokenCSRF.value = '{{ csrf_token() }}';
                        const payloadInput = document.createElement('input'); payloadInput.type = 'hidden'; payloadInput.name = 'cropped_image_data'; payloadInput.value = this.avatarBase64;
                        temporaryForm.appendChild(tokenCSRF); temporaryForm.appendChild(payloadInput);
                        document.body.appendChild(temporaryForm); temporaryForm.submit();
                    });
                }
            },
            triggerPhotoDeletion() {
                if (confirm("Apakah Anda yakin ingin menghapus foto profil?")) {
                    this.showOptionsModal = false; this.isSubmitting = true;
                    const deletePhotoForm = document.createElement('form');
                    deletePhotoForm.method = 'POST'; deletePhotoForm.action = "{{ route('admin.foto.update') }}";
                    const tokenCSRF = document.createElement('input'); tokenCSRF.type = 'hidden'; tokenCSRF.name = '_token'; tokenCSRF.value = '{{ csrf_token() }}';
                    const payloadDelete = document.createElement('input'); payloadDelete.type = 'hidden'; payloadDelete.name = 'cropped_image_data'; payloadDelete.value = 'HAPUS';
                    deletePhotoForm.appendChild(tokenCSRF); deletePhotoForm.appendChild(payloadDelete);
                    document.body.appendChild(deletePhotoForm); deletePhotoForm.submit();
                }
            }
        }));
    });
</script>
@endsection