<x-app-layout title="Manajemen Pengguna" header="Manajemen Pengguna" subtitle="Kelola akun pengguna, hak akses role, dan status keaktifan.">
    <div x-data="{
        formModal: false,
        deleteModal: false,
        isEdit: false,
        actionUrl: '{{ route('pengguna.store') }}',
        deleteUrl: '',
        deleteName: '',
        form: { name: '', email: '', role: 'Staf', status: 'Aktif', no_hp: '', password: '', password_confirmation: '' },
        openCreate() {
            this.isEdit = false;
            this.actionUrl = '{{ route('pengguna.store') }}';
            this.form = { name: '', email: '', role: 'Staf', status: 'Aktif', no_hp: '', password: '', password_confirmation: '' };
            this.formModal = true;
        },
        openEdit(user) {
            this.isEdit = true;
            this.actionUrl = '/pengguna/' + user.id;
            this.form = { name: user.name, email: user.email, role: user.role, status: user.status, no_hp: user.no_hp || '', password: '', password_confirmation: '' };
            this.formModal = true;
        },
        openDelete(id, name) {
            this.deleteUrl = '/pengguna/' + id;
            this.deleteName = name;
            this.deleteModal = true;
        }
    }">
        <!-- Toolbar Search & Filter -->
        <div class="sim-card p-4 mb-6 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
            <form method="GET" action="{{ route('pengguna.index') }}" class="flex flex-wrap items-center gap-2.5 flex-1">
                <div class="relative w-full sm:w-64">
                    <x-icon name="search" class="w-4 h-4 text-[#9CA3AF] absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" />
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama, email, no HP..." class="sim-input pl-9">
                </div>
                <select name="role" class="sim-select">
                    <option value="">Semua Role</option>
                    <option value="Admin" @selected(request('role') === 'Admin')>Admin</option>
                    <option value="Staf" @selected(request('role') === 'Staf')>Staf</option>
                    <option value="Manager" @selected(request('role') === 'Manager')>Manager</option>
                </select>
                <select name="status" class="sim-select">
                    <option value="">Semua Status</option>
                    <option value="Aktif" @selected(request('status') === 'Aktif')>Aktif</option>
                    <option value="Nonaktif" @selected(request('status') === 'Nonaktif')>Nonaktif</option>
                </select>
                <button type="submit" class="sim-btn-secondary">Filter</button>
                <a href="{{ route('pengguna.index') }}" class="sim-btn-secondary">
                    <x-icon name="rotate-ccw" class="w-3.5 h-3.5" />
                    <span>Reset</span>
                </a>
            </form>

            <button type="button" @click="openCreate()" class="sim-btn-primary shrink-0">
                <x-icon name="plus" class="w-4 h-4" />
                <span>Tambah Pengguna</span>
            </button>
        </div>

        <!-- Table -->
        <div class="sim-card overflow-hidden">
            <div class="overflow-x-auto">
                <table class="sim-table">
                    <thead class="sim-thead">
                        <tr>
                            <th class="sim-th"><x-sort-header column="name" label="Nama" /></th>
                            <th class="sim-th"><x-sort-header column="email" label="Email" /></th>
                            <th class="sim-th"><x-sort-header column="role" label="Role" /></th>
                            <th class="sim-th"><x-sort-header column="status" label="Status" /></th>
                            <th class="sim-th"><x-sort-header column="last_login_at" label="Login Terakhir" /></th>
                            <th class="sim-th-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="sim-tbody">
                        @forelse($users as $u)
                            <tr class="sim-tr">
                                <td class="sim-td">
                                    <div class="font-medium text-[#111827]">{{ $u->name }}</div>
                                    <div class="text-[12px] text-[#6B7280] tabular-nums">{{ $u->no_hp ?: '-' }}</div>
                                </td>
                                <td class="sim-td text-[#374151]">{{ $u->email }}</td>
                                <td class="sim-td">
                                    <x-status-badge variant="neutral" :dot="false">{{ $u->role }}</x-status-badge>
                                </td>
                                <td class="sim-td">
                                    <x-status-badge :variant="$u->status === 'Aktif' ? 'success' : 'danger'">
                                        {{ $u->status }}
                                    </x-status-badge>
                                </td>
                                <td class="sim-td text-[12px] text-[#6B7280] tabular-nums whitespace-nowrap">
                                    {{ $u->last_login_at ? $u->last_login_at->format('d/m/Y H:i') : 'Belum pernah' }}
                                </td>
                                <td class="sim-td text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1.5">
                                        <button type="button" @click="openEdit(@js($u->only(['id','name','email','role','status','no_hp'])))" class="sim-btn-action">
                                            <x-icon name="pencil" class="w-3.5 h-3.5" />
                                            <span>Ubah</span>
                                        </button>
                                        @if(auth()->id() !== $u->id)
                                            <button type="button" @click="openDelete({{ $u->id }}, @js($u->name))" class="sim-btn-action-danger">
                                                <x-icon name="trash-2" class="w-3.5 h-3.5" />
                                                <span>Hapus</span>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <x-empty-state colspan="6" message="Tidak ada data pengguna ditemukan." icon="users" />
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="px-4 py-3 border-t border-[#F0F1F3]">
                {{ $users->links() }}
            </div>
        </div>

        <!-- Modal Tambah / Edit -->
        <x-modal-box showVar="formModal" maxWidth="max-w-lg" title="Form Data Pengguna" subtitle="Lengkapi informasi akun dan hak akses pengguna.">
            <form method="POST" :action="actionUrl" class="space-y-4">
                @csrf
                <template x-if="isEdit"><input type="hidden" name="_method" value="PUT"></template>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <label class="sim-label">Nama Lengkap <span class="text-[#DC2626]">*</span></label>
                        <input type="text" name="name" x-model="form.name" required class="sim-input">
                    </div>

                    <div>
                        <label class="sim-label">Email <span class="text-[#DC2626]">*</span></label>
                        <input type="email" name="email" x-model="form.email" required class="sim-input">
                    </div>
                    <div>
                        <label class="sim-label">No. HP</label>
                        <input type="text" name="no_hp" x-model="form.no_hp" class="sim-input">
                    </div>

                    <div>
                        <label class="sim-label">Role <span class="text-[#DC2626]">*</span></label>
                        <select name="role" x-model="form.role" class="sim-select w-full">
                            <option value="Admin">Admin</option>
                            <option value="Staf">Staf</option>
                            <option value="Manager">Manager</option>
                        </select>
                    </div>
                    <div>
                        <label class="sim-label">Status <span class="text-[#DC2626]">*</span></label>
                        <select name="status" x-model="form.status" class="sim-select w-full">
                            <option value="Aktif">Aktif</option>
                            <option value="Nonaktif">Nonaktif</option>
                        </select>
                    </div>

                    <div>
                        <label class="sim-label" x-text="isEdit ? 'Kata Sandi Baru (Opsional)' : 'Kata Sandi *'"></label>
                        <input type="password" name="password" x-model="form.password" :required="!isEdit" class="sim-input">
                    </div>
                    <div>
                        <label class="sim-label" x-text="isEdit ? 'Konfirmasi Kata Sandi' : 'Konfirmasi Kata Sandi *'"></label>
                        <input type="password" name="password_confirmation" x-model="form.password_confirmation" :required="!isEdit" class="sim-input">
                    </div>
                </div>

                <div class="flex items-center justify-between gap-3 pt-4 border-t border-[#F0F1F3]">
                    <span class="text-[12px] text-[#6B7280]">* Wajib diisi</span>
                    <div class="flex items-center gap-2">
                        <button type="button" @click="formModal = false" class="sim-btn-secondary">Batal</button>
                        <button type="submit" :disabled="!form.name || !form.email" class="sim-btn-primary">Simpan</button>
                    </div>
                </div>
            </form>
        </x-modal-box>

        <!-- Modal Konfirmasi Hapus -->
        <x-modal-box showVar="deleteModal" maxWidth="max-w-sm">
            <div class="text-center">
                <div class="mx-auto w-11 h-11 rounded-full bg-red-50 text-[#DC2626] flex items-center justify-center mb-3">
                    <x-icon name="trash-2" class="w-5 h-5" />
                </div>
                <h3 class="text-[16px] font-semibold text-[#111827]">Konfirmasi Hapus</h3>
                <p class="text-[13px] text-[#6B7280] mt-1.5 mb-6">Apakah Anda yakin ingin menghapus pengguna <strong class="text-[#111827]" x-text="deleteName"></strong>?</p>
                <div class="flex justify-center gap-2.5">
                    <button type="button" @click="deleteModal = false" class="sim-btn-secondary flex-1">Batal</button>
                    <form method="POST" :action="deleteUrl" class="flex-1">
                        @csrf @method('DELETE')
                        <button type="submit" class="sim-btn-danger w-full">Ya, Hapus</button>
                    </form>
                </div>
            </div>
        </x-modal-box>
    </div>
</x-app-layout>
