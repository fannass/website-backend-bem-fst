<div class="col-12">
    <h2 class="page-title">{{ __('Identitas BEM') }}</h2>
    <div class="row">
        <div class="col-md-12 my-4">
            <div class="card shadow">
                <div class="card-body">
                    <form wire:submit="update">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label>Nama Organisasi *</label>
                                    <input type="text" class="form-control @error('name') is-invalid @enderror" wire:model="name">
                                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="form-group">
                                    <label>Deskripsi</label>
                                    <textarea class="form-control" wire:model="description" rows="5"></textarea>
                                </div>

                                <div class="form-group">
                                    <label>Alamat</label>
                                    <textarea class="form-control" wire:model="address" rows="3"></textarea>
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
                                            <label>Telepon</label>
                                            <input type="text" class="form-control" wire:model="phone">
                                        </div>
                                    </div>
                                </div>

                                <hr>
                                <h5>Media Sosial</h5>

                                <div class="form-group">
                                    <label>Instagram URL</label>
                                    <input type="url" class="form-control @error('instagram') is-invalid @enderror" wire:model="instagram" placeholder="https://instagram.com/username">
                                    @error('instagram') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="form-group">
                                    <label>Facebook URL</label>
                                    <input type="url" class="form-control @error('facebook') is-invalid @enderror" wire:model="facebook" placeholder="https://facebook.com/page">
                                    @error('facebook') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="form-group">
                                    <label>Twitter/X URL</label>
                                    <input type="url" class="form-control @error('twitter') is-invalid @enderror" wire:model="twitter" placeholder="https://twitter.com/username">
                                    @error('twitter') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="form-group">
                                    <label>YouTube URL</label>
                                    <input type="url" class="form-control @error('youtube') is-invalid @enderror" wire:model="youtube" placeholder="https://youtube.com/@channel">
                                    @error('youtube') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Logo</label>
                                    @if($existing_logo)
                                        <div class="mb-2">
                                            <img src="{{ asset('storage/' . $existing_logo) }}" class="img-fluid" style="max-height: 200px">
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
                                    <i class="fe fe-save"></i> Simpan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
