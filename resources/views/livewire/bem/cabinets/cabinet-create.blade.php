<div class="col-12">
    <h2 class="page-title">{{ __('Tambah Kabinet') }}</h2>
    <div class="row">
        <div class="col-md-12 my-4">
            <div class="card shadow">
                <div class="card-body">
                    <form wire:submit="save">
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
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" wire:model="name" placeholder="Contoh: Kabinet Harmoni">
                                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="form-group">
                                    <label>Tagline</label>
                                    <input type="text" class="form-control" wire:model="tagline" placeholder="Contoh: Bersama Membangun">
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

                                <hr>
                                <h5>Divisi</h5>
                                <p class="text-muted small">Tambahkan divisi-divisi yang ada di kabinet ini</p>

                                <div class="form-group">
                                    <div class="input-group">
                                        <input type="text" class="form-control" wire:model="newDivisionName" placeholder="Nama Divisi (contoh: Humas, Dana Usaha)">
                                        <div class="input-group-append">
                                            <button type="button" wire:click="addDivision" class="btn btn-success">
                                                <i class="fe fe-plus"></i> Tambah
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                @if(count($divisions) > 0)
                                    <ul class="list-group mb-3">
                                        @foreach($divisions as $index => $division)
                                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                                {{ $division['name'] }}
                                                <button type="button" wire:click="removeDivision({{ $index }})" class="btn btn-sm btn-danger">
                                                    <i class="fe fe-trash-2"></i>
                                                </button>
                                            </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <p class="text-muted small">Belum ada divisi ditambahkan</p>
                                @endif
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Logo Kabinet</label>
                                    <input type="file" class="form-control-file" wire:model="logo" accept="image/*">
                                    @if ($logo)
                                        <div class="mt-2">
                                            <img src="{{ $logo->temporaryUrl() }}" class="img-fluid" style="max-height: 200px">
                                        </div>
                                    @endif
                                </div>

                                <hr>

                                <button type="submit" class="btn btn-primary btn-block">
                                    <i class="fe fe-save"></i> Simpan
                                </button>
                                <a wire:navigate href="{{ route('cabinets.index') }}" class="btn btn-secondary btn-block">
                                    <i class="fe fe-x"></i> Batal
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
