@extends('layouts.app')

@section('title', 'Kelola Anggota Piket')

@section('content')
<div x-data="{
    openModal: false,
    isEdit: false,
    form: {
        id: null,
        name: '',
        position: 'Anggota',
        is_active: true
    },
    openCreateModal() {
        this.isEdit = false;
        this.form = {
            id: null,
            name: '',
            position: 'Anggota',
            is_active: true
        };
        this.openModal = true;
        this.$nextTick(() => lucide.createIcons());
    },
    openEditModal(member) {
        this.isEdit = true;
        this.form = {
            id: member.id,
            name: member.name,
            position: member.position,
            is_active: member.is_active
        };
        this.openModal = true;
        this.$nextTick(() => lucide.createIcons());
    }
}" class="space-y-6">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center space-x-2 text-xs font-semibold text-brand-600 dark:text-brand-400 uppercase tracking-wider">
                <i data-lucide="users" class="w-4 h-4"></i>
                <span>Database Anggota</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight mt-1">Kelola Anggota</h1>
            <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400 mt-1">Daftar anggota tim piket yang dapat ditugaskan pada jadwal roster harian dan piket MBG.</p>
        </div>

        @if(Auth::check() && Auth::user()->isAdmin())
        <button @click="openCreateModal()" 
                type="button" 
                class="inline-flex items-center space-x-2 px-4 py-2.5 rounded-2xl bg-brand-600 hover:bg-brand-700 text-white text-sm font-semibold shadow-md shadow-brand-600/25 hover:-translate-y-0.5 transition-all">
            <i data-lucide="user-plus" class="w-4 h-4"></i>
            <span>Tambah Anggota Baru</span>
        </button>
        @endif
    </div>

    <!-- Filter & Search Bar -->
    <div class="bg-white dark:bg-slate-900 rounded-2xl p-4 border border-slate-200/80 dark:border-slate-800 shadow-soft flex flex-col md:flex-row md:items-center justify-between gap-4">
        <form method="GET" action="{{ route('members.index') }}" class="flex-1 flex flex-col sm:flex-row items-center gap-3">
            <!-- Search Input -->
            <div class="relative w-full sm:w-80">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-slate-400 dark:text-slate-500">
                    <i data-lucide="search" class="w-4 h-4"></i>
                </div>
                <input type="text" 
                       name="search" 
                       value="{{ request('search') }}" 
                       placeholder="Cari nama atau jabatan..." 
                       class="w-full pl-9 pr-4 py-2 rounded-xl text-xs sm:text-sm bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white placeholder-slate-400 dark:placeholder-slate-500 focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition">
            </div>

            <!-- Status Filter -->
            <div class="w-full sm:w-44">
                <select name="status" 
                        onchange="this.form.submit()" 
                        class="w-full px-3 py-2 rounded-xl text-xs sm:text-sm bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition">
                    <option value="">Semua Status</option>
                    <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Aktif Saja</option>
                    <option value="inactive" {{ request('status') === 'inactive' ? 'selected' : '' }}>Nonaktif Saja</option>
                </select>
            </div>

            <button type="submit" class="w-full sm:w-auto px-4 py-2 rounded-xl bg-slate-100 dark:bg-slate-800 hover:bg-slate-200 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-300 text-xs font-bold transition">
                Terapkan
            </button>
            @if(request('search') || request('status'))
                <a href="{{ route('members.index') }}" class="text-xs text-rose-600 dark:text-rose-400 hover:underline font-semibold">Reset</a>
            @endif
        </form>

        <div class="text-xs text-slate-500 dark:text-slate-400 font-medium">
            Menampilkan <strong class="text-slate-800 dark:text-slate-200">{{ $members->total() }}</strong> total anggota
        </div>
    </div>

    <!-- Members Table / Cards -->
    <div class="bg-white dark:bg-slate-900 rounded-3xl border border-slate-200/80 dark:border-slate-800 shadow-soft overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-200 dark:border-slate-800 bg-slate-50/80 dark:bg-slate-800/80 text-[11px] font-extrabold uppercase tracking-wider text-slate-500 dark:text-slate-400">
                        <th class="py-4 px-6">Anggota</th>
                        <th class="py-4 px-6">Jabatan / Posisi</th>
                        <th class="py-4 px-6">Jadwal Ditugaskan</th>
                        <th class="py-4 px-6">Status</th>
                        @if(Auth::check() && Auth::user()->isAdmin())
                        <th class="py-4 px-6 text-right">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 dark:divide-slate-800 text-xs sm:text-sm">
                    @forelse($members as $member)
                        <tr class="hover:bg-slate-50/70 dark:hover:bg-slate-800/50 transition">
                            <!-- Member Name & Avatar -->
                            <td class="py-4 px-6">
                                <div class="flex items-center space-x-3.5">
                                    <img src="{{ $member->avatar_url }}" alt="{{ $member->name }}" class="w-10 h-10 rounded-2xl object-cover ring-1 ring-slate-200 dark:ring-slate-700">
                                    <div>
                                        <div class="font-bold text-slate-900 dark:text-white">{{ $member->name }}</div>
                                        <div class="text-[11px] text-slate-400 dark:text-slate-500">ID: #MEM-{{ str_pad($member->id, 3, '0', STR_PAD_LEFT) }}</div>
                                    </div>
                                </div>
                            </td>

                            <!-- Position -->
                            <td class="py-4 px-6">
                                <span class="px-2.5 py-1 rounded-xl text-xs font-semibold {{ in_array($member->position, ['Ketua', 'Koordinator Piket']) ? 'bg-brand-50 dark:bg-brand-950/60 text-brand-700 dark:text-brand-300 border border-brand-200 dark:border-brand-800' : 'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-slate-700' }}">
                                    {{ $member->position }}
                                </span>
                            </td>

                            <!-- Schedules Assigned -->
                            <td class="py-4 px-6">
                                @if($member->schedules->isNotEmpty())
                                    <div class="flex flex-wrap gap-1.5">
                                        @foreach($member->schedules as $sched)
                                            <span class="px-2 py-0.5 rounded-lg text-[10px] font-bold bg-blue-50 dark:bg-blue-950/60 text-blue-700 dark:text-blue-300 border border-blue-100 dark:border-blue-900">
                                                {{ $sched->day_of_week }} ({{ $sched->shift }})
                                            </span>
                                        @endforeach
                                    </div>
                                @else
                                    <span class="text-slate-400 dark:text-slate-500 italic text-xs">Belum ada tugas</span>
                                @endif
                            </td>

                            <!-- Active Status Toggle -->
                            <td class="py-4 px-6">
                                @if(Auth::check() && Auth::user()->isAdmin())
                                <form action="{{ route('members.toggle-status', $member->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" 
                                            class="inline-flex items-center space-x-1 px-2.5 py-1 rounded-full text-xs font-bold transition {{ $member->is_active ? 'bg-emerald-100 dark:bg-emerald-950/60 text-emerald-800 dark:text-emerald-300 hover:bg-emerald-200' : 'bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 hover:bg-slate-200' }}">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $member->is_active ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                        <span>{{ $member->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                                    </button>
                                </form>
                                @else
                                <span class="inline-flex items-center space-x-1 px-2.5 py-1 rounded-full text-xs font-bold {{ $member->is_active ? 'bg-emerald-100 dark:bg-emerald-950/60 text-emerald-800 dark:text-emerald-300' : 'bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $member->is_active ? 'bg-emerald-500' : 'bg-slate-400' }}"></span>
                                    <span>{{ $member->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                                </span>
                                @endif
                            </td>

                            <!-- Action Buttons -->
                            @if(Auth::check() && Auth::user()->isAdmin())
                            <td class="py-4 px-6 text-right">
                                <div class="inline-flex items-center space-x-2">
                                    <button @click="openEditModal({{ json_encode($member) }})" 
                                            type="button" 
                                            class="p-2 rounded-xl text-slate-500 dark:text-slate-400 hover:text-brand-600 dark:hover:text-brand-400 hover:bg-brand-50 dark:hover:bg-slate-800 transition" title="Edit Anggota">
                                        <i data-lucide="edit-3" class="w-4 h-4"></i>
                                    </button>

                                    <form action="{{ route('members.destroy', $member->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus {{ $member->name }}? Semua jadwal piket terkait juga akan terhapus.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="p-2 rounded-xl text-slate-500 dark:text-slate-400 hover:text-rose-600 dark:hover:text-rose-400 hover:bg-rose-50 dark:hover:bg-rose-950/60 transition" title="Hapus Anggota">
                                            <i data-lucide="trash-2" class="w-4 h-4"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                            @endif
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-12 text-center text-slate-400 dark:text-slate-500">
                                <div class="w-12 h-12 mx-auto rounded-2xl bg-slate-100 dark:bg-slate-800 text-slate-400 dark:text-slate-500 flex items-center justify-center mb-2">
                                    <i data-lucide="users" class="w-6 h-6"></i>
                                </div>
                                <span class="font-medium">Tidak ada anggota yang cocok dengan pencarian.</span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($members->hasPages())
            <div class="p-4 border-t border-slate-100 dark:border-slate-800 bg-slate-50/50 dark:bg-slate-800/50">
                {{ $members->links() }}
            </div>
        @endif
    </div>

    <!-- MODAL: TAMBAH / EDIT ANGGOTA -->
    <div x-show="openModal" 
         class="fixed inset-0 z-50 overflow-y-auto" 
         x-cloak>
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" @click="openModal = false"></div>

        <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
            <div class="relative transform overflow-hidden rounded-3xl bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800 text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-lg p-6 sm:p-8 space-y-6"
                 @click.away="openModal = false">
                
                <div class="flex items-center space-x-3 pb-3 border-b border-slate-100 dark:border-slate-800">
                    <div class="w-12 h-12 rounded-2xl bg-brand-50 dark:bg-brand-950/60 text-brand-600 dark:text-brand-400 flex items-center justify-center">
                        <i data-lucide="user-cog" class="w-6 h-6"></i>
                    </div>
                    <div>
                        <h3 class="text-lg font-bold text-slate-900 dark:text-white" x-text="isEdit ? 'Edit Data Anggota' : 'Tambah Anggota Baru'"></h3>
                        <p class="text-xs text-slate-500 dark:text-slate-400">Lengkapi identitas anggota roster piket</p>
                    </div>
                </div>

                <form :action="isEdit ? '/members/' + form.id : '{{ route('members.store') }}'" 
                      method="POST" 
                      enctype="multipart/form-data" 
                      class="space-y-4">
                    @csrf
                    <template x-if="isEdit">
                        <input type="hidden" name="_method" value="PUT">
                    </template>

                    <!-- Name -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">Nama Lengkap</label>
                        <input type="text" 
                               name="name" 
                               x-model="form.name" 
                               required 
                               placeholder="Contoh: Budi Santoso" 
                               class="w-full px-3.5 py-2.5 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition">
                    </div>

                    <!-- Position / Role -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">Jabatan / Posisi</label>
                        <select name="position" 
                                x-model="form.position" 
                                required 
                                class="w-full px-3.5 py-2.5 rounded-xl text-sm bg-slate-50 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-900 dark:text-white focus:bg-white dark:focus:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-brand-500/20 focus:border-brand-500 transition">
                            @foreach($positions as $pos)
                                <option value="{{ $pos }}">{{ $pos }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Avatar Upload -->
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 dark:text-slate-300 mb-1.5">Foto Profil / Avatar (Opsional)</label>
                        <input type="file" 
                               name="avatar" 
                               accept="image/*" 
                               class="w-full text-xs text-slate-500 dark:text-slate-400 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-brand-50 dark:file:bg-brand-950/60 file:text-brand-700 dark:file:text-brand-300 hover:file:bg-brand-100 transition">
                        <span class="text-[11px] text-slate-400 dark:text-slate-500 mt-1 block">Format: JPG, PNG, WebP (Maks 2MB). Jika kosong, avatar otomatis digenerate.</span>
                    </div>

                    <!-- Active Status -->
                    <div class="pt-2">
                        <label class="flex items-center space-x-2.5 cursor-pointer">
                            <input type="checkbox" 
                                   name="is_active" 
                                   value="1" 
                                   x-model="form.is_active" 
                                   class="rounded text-brand-600 focus:ring-brand-500">
                            <span class="text-xs font-semibold text-slate-700 dark:text-slate-300">Anggota Aktif untuk Penugasan Jadwal</span>
                        </label>
                    </div>

                    <div class="pt-4 flex items-center justify-end space-x-3 border-t border-slate-100 dark:border-slate-800">
                        <button type="button" @click="openModal = false" class="px-4 py-2.5 rounded-xl border border-slate-200 dark:border-slate-700 text-xs font-bold text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 transition">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-brand-600 hover:bg-brand-700 text-white text-xs font-bold shadow-md shadow-brand-500/25 transition">
                            <span x-text="isEdit ? 'Simpan Perubahan' : 'Tambah Anggota'"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection
