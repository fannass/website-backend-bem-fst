<div class="col-12">
    <h2 class="page-title">{{ __('Edit Post') }}</h2>
    <div class="row">
        <div class="col-md-12 my-4">
            <div class="card shadow">
                <div class="card-body">
                    <form wire:submit="update">
                        <div class="row">
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label>Judul *</label>
                                    <input type="text" class="form-control @error('title') is-invalid @enderror" wire:model="title">
                                    @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="form-group">
                                    <label>Konten *</label>
                                    <textarea class="form-control @error('content') is-invalid @enderror" wire:model="content" rows="10"></textarea>
                                    @error('content') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    <small class="form-text text-muted">Gunakan HTML untuk formatting</small>
                                </div>

                                <div class="form-group">
                                    <label>Excerpt (Ringkasan)</label>
                                    <textarea class="form-control" wire:model="excerpt" rows="3"></textarea>
                                </div>

                                <hr>
                                <h5>SEO Settings</h5>

                                <div class="form-group">
                                    <label>Meta Title</label>
                                    <input type="text" class="form-control" wire:model="meta_title">
                                    <small class="form-text text-muted">Kosongkan untuk otomatis menggunakan judul</small>
                                </div>

                                <div class="form-group">
                                    <label>Meta Description</label>
                                    <textarea class="form-control" wire:model="meta_description" rows="2"></textarea>
                                </div>

                                <div class="form-group">
                                    <label>Canonical URL</label>
                                    <input type="url" class="form-control" wire:model="canonical_url">
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Kategori *</label>
                                    <select class="custom-select @error('category') is-invalid @enderror" wire:model="category">
                                        <option value="news">Berita</option>
                                        <option value="event">Kegiatan</option>
                                    </select>
                                    @error('category') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="form-group">
                                    <label>Status *</label>
                                    <select class="custom-select @error('status') is-invalid @enderror" wire:model="status">
                                        <option value="draft">Draft</option>
                                        <option value="published">Published</option>
                                    </select>
                                    @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="form-group">
                                    <label>Tanggal Publish</label>
                                    <input type="datetime-local" class="form-control" wire:model="published_at">
                                </div>

                                <div class="form-group">
                                    <label>Featured Image</label>
                                    @if($existing_image)
                                        <div class="mb-2">
                                            <img src="{{ asset('storage/' . $existing_image) }}" class="img-fluid" style="max-height: 150px">
                                            <p class="text-muted small mt-1">Gambar saat ini</p>
                                        </div>
                                    @endif
                                    <input type="file" class="form-control-file" wire:model="featured_image" accept="image/*">
                                    @if ($featured_image)
                                        <div class="mt-2">
                                            <img src="{{ $featured_image->temporaryUrl() }}" class="img-fluid" style="max-height: 200px">
                                            <p class="text-muted small mt-1">Preview gambar baru</p>
                                        </div>
                                    @endif
                                </div>

                                <hr>

                                <button type="submit" class="btn btn-primary btn-block">
                                    <i class="fe fe-save"></i> Update
                                </button>
                                <a wire:navigate href="{{ route('posts.index') }}" class="btn btn-secondary btn-block">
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
