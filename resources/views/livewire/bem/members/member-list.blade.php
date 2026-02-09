<div class="col-12">
    <h2 class="page-title">{{ __('Anggota') }}</h2>
    <div class="row">
        <div class="col-md-12 my-4">
            <div class="card shadow">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col">
                            <strong class="card-title">Daftar Anggota</strong>
                        </div>
                        <div class="col-auto">
                            <a wire:navigate href="{{ route('members.create') }}" class="btn btn-primary">
                                <i class="fe fe-plus"></i> Tambah Anggota
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-3">
                            <label class="small">Filter Kabinet</label>
                            <select class="custom-select" wire:model.live="cabinet_id">
                                <option value="">Semua Kabinet</option>
                                @foreach($cabinets as $cabinet)
                                    <option value="{{ $cabinet->id }}">{{ $cabinet->name }} ({{ $cabinet->period->year_start }}-{{ $cabinet->period->year_end }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="small">Filter Divisi</label>
                            <select class="custom-select" wire:model.live="division_id" {{ !$cabinet_id ? 'disabled' : '' }}>
                                <option value="">Semua Divisi</option>
                                @foreach($divisions as $division)
                                    <option value="{{ $division->id }}">{{ $division->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="small">Cari</label>
                            <input type="text" class="form-control" wire:model.live="query" placeholder="Nama atau Jabatan...">
                        </div>
                    </div>

                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th width="5%">#</th>
                                <th width="15%">Foto</th>
                                <th width="20%">Nama</th>
                                <th width="12%">Prodi</th>
                                <th width="13%">Jabatan</th>
                                <th width="20%">Divisi</th>
                                <th width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($members as $member)
                                <tr>
                                    <td>{{ ($members->currentPage() - 1) * $members->perPage() + $loop->iteration }}</td>
                                    <td>
                                        @if($member->photo)
                                            <img src="{{ asset('storage/' . $member->photo) }}" class="rounded" style="width: 50px; height: 50px; object-fit: cover;">
                                        @else
                                            <div class="bg-secondary rounded d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                                <i class="fe fe-user text-white"></i>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <strong>{{ $member->name }}</strong><br>
                                        @if($member->email)
                                            <small class="text-muted">{{ $member->email }}</small>
                                        @endif
                                    </td>
                                    <td><span class="badge badge-secondary">{{ $member->prodi }}</span></td>
                                    <td><span class="badge badge-info">{{ $member->position }}</span></td>
                                    <td>
                                        {{ $member->division->name }}<br>
                                        <small class="text-muted">{{ $member->division->cabinet->name }}</small>
                                    </td>
                                    <td>
                                        <a wire:navigate href="{{ route('members.edit', $member->id) }}" class="btn btn-sm btn-primary" title="Edit">
                                            <i class="fe fe-edit"></i>
                                        </a>
                                        <button wire:click="delete({{ $member->id }})" class="btn btn-sm btn-danger" title="Hapus"
                                                wire:confirm="Yakin ingin menghapus anggota ini?">
                                            <i class="fe fe-trash-2"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center text-muted">
                                        @if($cabinet_id)
                                            Belum ada anggota di kabinet ini
                                        @else
                                            Belum ada anggota. Pilih kabinet aktif terlebih dahulu.
                                        @endif
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="mt-3">
                        {{ $members->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
