<div class="col-12">
    <h2 class="page-title">{{ __('Kabinet') }}</h2>
    <div class="row">
        <div class="col-md-12 my-4">
            <div class="card shadow">
                <div class="card-header">
                    <div class="row align-items-center">
                        <div class="col">
                            <strong class="card-title">Daftar Kabinet</strong>
                        </div>
                        <div class="col-auto">
                            <a wire:navigate href="{{ route('cabinets.create') }}" class="btn btn-primary">
                                <i class="fe fe-plus"></i> Tambah Kabinet
                            </a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <input type="text" class="form-control" wire:model.live="query" placeholder="Cari kabinet...">
                        </div>
                    </div>

                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th width="5%">#</th>
                                <th width="25%">Nama Kabinet</th>
                                <th width="15%">Periode</th>
                                <th width="15%">Ketua</th>
                                <th width="25%">Tema</th>
                                <th width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($cabinets as $cabinet)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td><strong>{{ $cabinet->name }}</strong></td>
                                    <td>
                                        @if($cabinet->period)
                                            {{ $cabinet->period->name }}<br>
                                            <small class="text-muted">{{ $cabinet->period->year_start }}-{{ $cabinet->period->year_end }}</small>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>{{ $cabinet->president_name ?? '-' }}</td>
                                    <td>{{ Str::limit($cabinet->theme, 50) }}</td>
                                    <td>
                                        <a wire:navigate href="{{ route('cabinets.edit', $cabinet->id) }}" class="btn btn-sm btn-primary" title="Edit">
                                            <i class="fe fe-edit"></i>
                                        </a>
                                        <button wire:click="delete({{ $cabinet->id }})" class="btn btn-sm btn-danger" title="Hapus"
                                                wire:confirm="Yakin ingin menghapus kabinet ini? Data divisi dan anggota juga akan terhapus.">
                                            <i class="fe fe-trash-2"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">Belum ada kabinet</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="mt-3">
                        {{ $cabinets->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
