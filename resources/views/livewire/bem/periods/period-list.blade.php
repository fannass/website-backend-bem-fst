<div class="col-12">
    <h2 class="page-title">{{ __('Periode') }}</h2>
    <div class="row">
        <div class="col-md-12 my-4">
            <div class="card shadow mb-4">
                <div class="card-header">
                    <strong class="card-title">{{ $editMode ? 'Edit Periode' : 'Tambah Periode Baru' }}</strong>
                </div>
                <div class="card-body">
                    <form wire:submit="{{ $editMode ? 'update' : 'save' }}">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Nama Periode *</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" wire:model="name" placeholder="Contoh: Kabinet Harmoni">
                                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Tahun Mulai *</label>
                                    <input type="number" class="form-control @error('year_start') is-invalid @enderror" wire:model="year_start" placeholder="2025">
                                    @error('year_start') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>Tahun Selesai *</label>
                                    <input type="number" class="form-control @error('year_end') is-invalid @enderror" wire:model="year_end" placeholder="2026">
                                    @error('year_end') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                            <div class="col-md-2">
                                <label class="d-block">&nbsp;</label>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fe fe-{{ $editMode ? 'save' : 'plus' }}"></i> {{ $editMode ? 'Update' : 'Tambah' }}
                                </button>
                                @if($editMode)
                                    <button type="button" wire:click="resetForm" class="btn btn-secondary">
                                        <i class="fe fe-x"></i>
                                    </button>
                                @endif
                            </div>
                        </div>
                        <div class="form-group">
                            <label>Deskripsi</label>
                            <textarea class="form-control" wire:model="description" rows="2"></textarea>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card shadow">
                <div class="card-body">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th width="5%">#</th>
                                <th width="25%">Nama Periode</th>
                                <th width="15%">Tahun</th>
                                <th width="35%">Deskripsi</th>
                                <th width="10%">Status</th>
                                <th width="10%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($periods as $period)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td><strong>{{ $period->name }}</strong></td>
                                    <td>{{ $period->year_start }} - {{ $period->year_end }}</td>
                                    <td>{{ $period->description }}</td>
                                    <td>
                                        @if($period->is_active)
                                            <span class="badge badge-success">Aktif</span>
                                        @else
                                            <span class="badge badge-secondary">Tidak Aktif</span>
                                        @endif
                                    </td>
                                    <td>
                                        <button wire:click="edit({{ $period->id }})" class="btn btn-sm btn-primary" title="Edit">
                                            <i class="fe fe-edit"></i>
                                        </button>
                                        <button wire:click="toggleActive({{ $period->id }})" class="btn btn-sm btn-{{ $period->is_active ? 'warning' : 'success' }}" title="{{ $period->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                            <i class="fe fe-{{ $period->is_active ? 'pause' : 'play' }}"></i>
                                        </button>
                                        <button wire:click="delete({{ $period->id }})" class="btn btn-sm btn-danger" title="Hapus" 
                                                wire:confirm="Yakin ingin menghapus periode ini?">
                                            <i class="fe fe-trash-2"></i>
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted">Belum ada periode</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    <div class="mt-3">
                        {{ $periods->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
