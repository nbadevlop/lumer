<div>
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Manajemen Pejabat & TU Fakultas</h2>
        <p class="text-gray-500 text-sm mt-1">Kelola akun staf administrasi dan penunjukan struktural dosen.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
        
        <!-- ========================================== -->
        <!-- KOLOM KIRI: BLOK TU FAKULTAS -->
        <!-- ========================================== -->
        <div>
            <!-- Form Input TU -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5 mb-6">
                <h3 class="font-bold text-blue-900 border-b pb-2 mb-4">{{ $isEditTu ? 'Edit Data TU Fakultas' : 'Buat Akun TU Fakultas (Admin Fak)' }}</h3>
                
                @if (session()->has('success_tu')) 
                    <div class="bg-emerald-100 text-emerald-700 p-2 rounded mb-4 text-sm font-bold">{{ session('success_tu') }}</div> 
                @endif

                @if($isEditTu)
                    <div class="bg-yellow-50 border-l-4 border-yellow-500 p-3 mb-4 text-xs text-yellow-700 font-bold flex justify-between items-center">
                        <span>Mode Edit & Mutasi TU</span>
                        <button type="button" wire:click="batalEditTu" class="text-yellow-800 hover:underline">Batal</button>
                    </div>
                @endif
                
                <form wire:submit.prevent="simpanTu" class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-xs font-bold text-gray-600">Nama Lengkap</label>
                            <input type="text" wire:model="tu_nama" class="w-full text-sm border-gray-300 rounded mt-1" required>
                        </div>
                        <div>
                            <label class="text-xs font-bold text-gray-600">NIP (Opsional)</label>
                            <input type="text" wire:model="tu_nip" class="w-full text-sm border-gray-300 rounded mt-1">
                        </div>
                    </div>
                    <div>
                        <label class="text-xs font-bold text-gray-600">Tugas di Fakultas</label>
                        <select wire:model="tu_fakultas_id" class="w-full text-sm border-gray-300 rounded mt-1" required>
                            <option value="">-- Pilih Fakultas --</option>
                            @foreach($fakultas as $f) 
                                <option value="{{ $f->id }}">{{ $f->nama_fakultas }}</option> 
                            @endforeach
                        </select>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="text-xs font-bold text-gray-600">Email Akun</label>
                            <input type="email" wire:model="tu_email" class="w-full text-sm border-gray-300 rounded mt-1" required>
                        </div>
                        <div>
                            <label class="text-xs font-bold text-gray-600">Password @if($isEditTu)<span class="text-[9px] text-gray-400 font-normal">(Kosongkan jika tak diubah)</span>@endif</label>
                            <input type="password" wire:model="tu_password" class="w-full text-sm border-gray-300 rounded mt-1" {{ $isEditTu ? '' : 'required' }}>
                        </div>
                    </div>
                    <button type="submit" class="w-full {{ $isEditTu ? 'bg-yellow-600 hover:bg-yellow-700' : 'bg-blue-600 hover:bg-blue-700' }} text-white font-bold py-2 rounded shadow transition">
                        {{ $isEditTu ? 'Simpan Perubahan' : 'Buat Akun TU' }}
                    </button>
                </form>
            </div>

            <!-- Daftar TU Aktif -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
                <h3 class="font-bold text-gray-700 mb-3 text-sm">Daftar Admin Fakultas</h3>
                <ul class="divide-y text-sm">
                    @foreach($daftarTu as $tu)
                    <li class="py-2 flex justify-between items-center">
                        <div>
                            <span class="font-bold">{{ $tu->nama_lengkap }}</span><br>
                            <span class="text-xs text-gray-500">{{ $tu->fakultas->nama_fakultas }} | {{ $tu->user->email ?? 'Tidak ada email' }}</span>
                        </div>
                        <button wire:click="editTu({{ $tu->id }})" class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded text-xs font-bold hover:bg-yellow-200 transition">Edit</button>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <!-- ========================================== -->
        <!-- KOLOM KANAN: BLOK PEJABAT STRUKTURAL -->
        <!-- ========================================== -->
        <div>
            <!-- Form Input Struktural -->
            <div class="bg-white rounded-xl shadow-sm border border-emerald-200 p-5 mb-6 border-t-4 border-t-emerald-500">
                <h3 class="font-bold text-emerald-900 border-b pb-2 mb-4">Penunjukan Dekan / Kaprodi</h3>
                @if (session()->has('success_jabatan')) 
                    <div class="bg-emerald-100 text-emerald-700 p-2 rounded mb-4 text-sm font-bold">{{ session('success_jabatan') }}</div> 
                @endif
                
                <form wire:submit.prevent="simpanJabatan" class="space-y-4">
                    
                    @if($isEdit)
                        <div class="bg-yellow-50 border-l-4 border-yellow-500 p-3 mb-4 text-xs text-yellow-700 font-bold flex justify-between items-center">
                            <span>Mode Pergantian Pejabat: {{ $jabatan }}</span>
                            <button type="button" wire:click="batalEdit" class="text-yellow-800 hover:underline">Batal</button>
                        </div>
                    @endif

                    <!-- 1. Pilih Dosen & Jabatan -->
                    <div>
                        <label class="text-xs font-bold text-gray-600">Pilih Dosen {{ $isEdit ? 'Pengganti' : '' }}</label>
                        <select wire:model="dosen_id" class="w-full text-sm border-gray-300 rounded mt-1" required>
                            <option value="">-- Cari Dosen --</option>
                            @foreach($dosen as $d) 
                                <option value="{{ $d->id }}">{{ $d->nama_dosen }}</option> 
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="text-xs font-bold text-gray-600">Tetapkan Jabatan</label>
                        <select wire:model.live="jabatan" class="w-full text-sm border-gray-300 rounded mt-1 {{ $isEdit ? 'bg-gray-100 cursor-not-allowed' : '' }}" required {{ $isEdit ? 'disabled' : '' }}>
                            <option value="">-- Pilih --</option>
                            <option value="Dekan">Dekan Fakultas</option>
                            <option value="Kaprodi">Ketua Program Studi</option>
                        </select>
                    </div>

                    <!-- 2. Area Spesifik (Fakultas / Prodi) -->
                    @if($jabatan === 'Dekan')
                    <div>
                        <label class="text-xs font-bold text-gray-600">Untuk Fakultas</label>
                        <select wire:model="jab_fakultas_id" class="w-full text-sm border-gray-300 rounded mt-1 {{ $isEdit ? 'bg-gray-100 cursor-not-allowed' : '' }}" required {{ $isEdit ? 'disabled' : '' }}>
                            <option value="">-- Pilih Fakultas --</option>
                            @foreach($fakultas as $f) 
                                <option value="{{ $f->id }}">{{ $f->nama_fakultas }}</option> 
                            @endforeach
                        </select>
                    </div>
                    @elseif($jabatan === 'Kaprodi')
                    <div>
                        <label class="text-xs font-bold text-gray-600">Untuk Program Studi</label>
                        <select wire:model="jab_prodi_id" class="w-full text-sm border-gray-300 rounded mt-1 {{ $isEdit ? 'bg-gray-100 cursor-not-allowed' : '' }}" required {{ $isEdit ? 'disabled' : '' }}>
                            <option value="">-- Pilih Prodi --</option>
                            @foreach($prodi as $p) 
                                <option value="{{ $p->id }}">{{ $p->nama_prodi }} ({{ $p->fakultas->nama_fakultas ?? '-' }})</option> 
                            @endforeach
                        </select>
                    </div>
                    @endif

                    <!-- 3. Pembuatan Akun Email/Password untuk Pejabat -->
                    @if(!$isEdit)
                    <div class="border-t border-emerald-200 pt-4 mt-2">
                        <p class="text-xs font-bold text-emerald-800 mb-2 uppercase">Kredensial Login Struktural</p>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="text-[10px] font-bold text-gray-600 uppercase">Email</label>
                                <input type="email" wire:model="jab_email" placeholder="dekan@kampus.ac.id" class="w-full text-sm border-gray-300 rounded mt-1">
                            </div>
                            <div>
                                <label class="text-[10px] font-bold text-gray-600 uppercase">Password</label>
                                <input type="password" wire:model="jab_password" placeholder="Minimal 6 karakter" class="w-full text-sm border-gray-300 rounded mt-1">
                            </div>
                        </div>
                    </div>
                    @endif

                    <button type="submit" class="w-full {{ $isEdit ? 'bg-yellow-600 hover:bg-yellow-700' : 'bg-emerald-600 hover:bg-emerald-700' }} text-white font-bold py-2 rounded shadow transition mt-4">
                        {{ $isEdit ? 'Simpan Pergantian Pejabat' : 'Tetapkan Jabatan & Buat Akun' }}
                    </button>
                </form>
            </div>

            <!-- Daftar Pejabat Aktif -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-5">
                <h3 class="font-bold text-gray-700 mb-3 text-sm">Pejabat Struktural Aktif</h3>
                <ul class="divide-y text-sm">
                    @foreach($daftarPejabat as $pjb)
                    @if($pjb->nama_jabatan != 'Rektor')
                    <li class="py-2 flex justify-between items-center">
                        <div class="flex flex-col">
                            <span class="font-bold text-gray-900">{{ $pjb->dosen->nama_dosen }}</span>
                            <span class="text-xs text-blue-600 font-bold uppercase">
                                {{ $pjb->nama_jabatan }} 
                                @if($pjb->nama_jabatan === 'Dekan')
                                    {{ $pjb->fakultas->nama_fakultas ?? '-' }}
                                @elseif($pjb->nama_jabatan === 'Kaprodi')
                                    {{ $pjb->prodi->nama_prodi ?? '-' }}
                                @endif
                            </span>
                            <span class="text-[10px] text-gray-500 mt-0.5 font-medium"><span class="font-bold">Akun:</span> {{ $pjb->dosen->user->email ?? 'Belum ada akun' }}</span>
                        </div>
                        <button wire:click="editJabatan({{ $pjb->id }})" class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded text-xs font-bold hover:bg-yellow-200 transition">Ganti</button>
                    </li>
                    @endif
                    @endforeach
                </ul>
            </div>
        </div>

    </div>
</div>