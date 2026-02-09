<div class="col-12">
    <h2 class="page-title">{{ __('Edit Kabinet') }}</h2>
    <div class="row">
        <div class="col-md-12 my-4">
            <div class="card shadow">
                <div class="card-body">
                    <form wire:submit="update">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label>Periode *</label>
                                    <select class="custom-select @error('period_id') is-invalid @enderror" wire:model="period_id">
                                        <option value="">-- Pilih Periode --</option>
                                        @foreach($periods as $period)
                                            <option value="{{ $period->id }}">{{ $period->name }} ({{ $period->year_start }}-{{ $period->year_end }})</option>
                                        @endforeach
                                    </select>
                                    @error('period_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="form-group">
                                    <label>Nama Kabinet *</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" wire:model="name">
                                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="form-group">
                                    <label>Tagline</label>
                                    <input type="text" class="form-control" wire:model="tagline">
                                </div>

                                <div class="form-group">
                                    <label>Visi</label>
                                    <textarea class="form-control" wire:model="vision" rows="4"></textarea>
                                </div>

                                <div class="form-group">
                                    <label>Misi</label>
                                    <textarea class="form-control" wire:model="mission" rows="5"></textarea>
                                    <small class="form-text text-muted">Pisahkan setiap misi dengan enter/baris baru</small>
                                </div>

                                <div class="form-group">
                                    <label>Deskripsi</label>
                                    <textarea class="form-control" wire:model="description" rows="3"></textarea>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Logo Kabinet</label>
                                    @if($existing_logo)
                                        <div class="mb-2">
                                            <img src="{{ asset('storage/' . $existing_logo) }}" class="img-fluid" style="max-height: 150px">
                                            <p class="text-muted small mt-1">Logo saat ini</p>
                                        </div>
                                    @endif
                                    <input type="file" class="form-control-file" wire:model="logo" accept="image/*">
                                    @if ($logo)
                                        <div class="mt-2">
                                            <img src="{{ $logo->temporaryUrl() }}" class="img-fluid" style="max-height: 200px">
                                            <p class="text-muted small mt-1">Preview logo baru</p>
                                        </div>
                                    @endif
                                </div>

                                <hr>

                                <button type="submit" class="btn btn-primary btn-block">
                                    <i class="fe fe-save"></i> Update
                                </button>
                                <a wire:navigate href="{{ route('cabinets.index') }}" class="btn btn-secondary btn-block">
                                    <i class="fe fe-x"></i> Batal
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            @if(!empty($divisions))
            <div class="card shadow mt-4">
                <div class="card-header">
                    <strong>Divisi</strong>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <div class="input-group">
                            <input type="text" class="form-control" wire:model="newDivisionName" placeholder="Nama Divisi Baru">
                            <div class="input-group-append">
                                <button type="button" wire:click="addDivision" class="btn btn-success">
                                    <i class="fe fe-plus"></i> Tambah Divisi
                                </button>
                            </div>
                        </div>
                    </div>

                    <table class="table">
                        <thead>
                            <tr>
                                <th>Nama Divisi</th>
                                <th>Jumlah Anggota</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($divisions as $division)
                                <tr>
                                    <td><strong>{{ $division['name'] }}</strong></td>
                                    <td>
                                        @if(!empty($division['members']))
                                            {{ count($division['members']) }} anggota
                                        @else
                                            0 anggota
                                        @endif
                                    </td>
                                    <td>
                                        <button type="button" wire:click="removeDivision({{ $division['id'] }})" class="btn btn-sm btn-danger"
                                                wire:confirm="Yakin hapus divisi ini? Semua anggota di divisi ini juga akan terhapus.">
                                            <i class="fe fe-trash-2"></i> Hapus
                                        </button>
                                    </td>
                                </tr>
                                @if(!empty($division['members']))
                                    <tr>
                                        <td colspan="3">
                                            <small class="text-muted">
                                                Anggota: 
                                                @foreach($division['members'] as $member)
                                                    {{ $member['name'] }} ({{ $member['position'] }}){{ !$loop->last ? ', ' : '' }}
                                                @endforeach
                                            </small>
                                        </td>
                                    </tr>
                                @endif
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
            @else
            <div class="card shadow mt-4">
                <div class="card-header">
                    <strong>Divisi</strong>
                </div>
                <div class="card-body">
                    <div class="form-group">
                        <div class="input-group">
                            <input type="text" class="form-control" wire:model="newDivisionName" placeholder="Nama Divisi Baru">
                            <div class="input-group-append">
                                <button type="button" wire:click="addDivision" class="btn btn-success">
                                    <i class="fe fe-plus"></i> Tambah Divisi
                                </button>
                            </div>
                        </div>
                    </div>
                    <p class="text-muted">Belum ada divisi. Tambahkan divisi terlebih dahulu.</p>
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
