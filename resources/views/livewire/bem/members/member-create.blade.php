<div class="col-12">
    <h2 class="page-title">{{ __('Tambah Anggota') }}</h2>
    <div class="row">
        <div class="col-md-12 my-4">
            <div class="card shadow">
                <div class="card-body">
                    <form wire:submit="save" enctype="multipart/form-data">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label>Kabinet *</label>
                                    <select class="custom-select @error('cabinet_id') is-invalid @enderror" wire:model.live="cabinet_id">
                                        <option value="">-- Pilih Kabinet --</option>
                                        @foreach($cabinets as $cabinet)
                                            <option value="{{ $cabinet->id }}">{{ $cabinet->name }} ({{ $cabinet->period->year_start }}-{{ $cabinet->period->year_end }})</option>
                                        @endforeach
                                    </select>
                                    <small class="form-text text-muted">Hanya menampilkan kabinet dari periode aktif</small>
                                </div>

                                <div class="form-group">
                                    <label>Divisi *</label>
                                    <select class="custom-select @error('division_id') is-invalid @enderror" wire:model="division_id" {{ !$cabinet_id ? 'disabled' : '' }}>
                                        <option value="">-- Pilih Divisi --</option>
                                        @foreach($divisions as $division)
                                            <option value="{{ $division->id }}">{{ $division->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('division_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="form-group">
                                    <label>Nama Lengkap *</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" wire:model="name">
                                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="form-group">
                                    <label>Program Studi *</label>
                                    <select class="custom-select @error('prodi') is-invalid @enderror" wire:model="prodi">
                                        <option value="">-- Pilih Prodi --</option>
                                        <option value="Teknologi Informasi">Teknologi Informasi</option>
                                        <option value="Bioteknologi">Bioteknologi</option>
                                        <option value="Arsitektur">Arsitektur</option>
                                    </select>
                                    @error('prodi') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="form-group">
                                    <label>Jabatan *</label>
                                    <input type="text" class="form-control @error('position') is-invalid @enderror" wire:model="position" placeholder="Contoh: Ketua, Wakil, Anggota">
                                    @error('position') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>Email</label>
                                            <input type="email" class="form-control @error('email') is-invalid @enderror" wire:model="email">
                                            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label>No. Telepon</label>
                                            <input type="text" class="form-control" wire:model="phone">
                                        </div>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label>Bio</label>
                                    <textarea class="form-control" wire:model="bio" rows="3"></textarea>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Foto</label>
                                    <input type="file" class="form-control-file" wire:model="photo" accept="image/*">
                                    @if ($photo)
                                        <div class="mt-2">
                                            <img src="{{ $photo->temporaryUrl() }}" class="img-fluid rounded" style="max-height: 250px">
                                        </div>
                                    @endif
                                </div>

                                <hr>

                                <button type="submit" class="btn btn-primary btn-block">
                                    <i class="fe fe-save"></i> Simpan
                                </button>
                                <a wire:navigate href="{{ route('members.index') }}" class="btn btn-secondary btn-block">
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
