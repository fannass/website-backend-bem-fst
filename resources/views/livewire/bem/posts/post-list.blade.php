<div class="col-12">
    <h2 class="page-title">{{ __('Daftar Post (Berita & Kegiatan)') }}</h2>
    <div class="row">
        <div class="col-md-12 my-4">
            <div class="card shadow">
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-2">
                            <select class="custom-select" wire:model.live="per_page">
                                    <option value="10">10</option>
                                    <option value="20">20</option>
                                    <option value="50">50</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <select class="custom-select" wire:model.live="category">
                                    <option value="">Semua Kategori</option>
                                    <option value="news">Berita</option>
                                    <option value="event">Kegiatan</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <select class="custom-select" wire:model.live="status">
                                    <option value="">Semua Status</option>
                                    <option value="draft">Draft</option>
                                    <option value="published">Published</option>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <input type="text" placeholder="Cari..." class="form-control" wire:model.live.debounce.500ms="query">
                            </div>
                            <div class="col-md-3 text-right">
                                <a wire:navigate href="{{ route('posts.create') }}" class="btn btn-primary">
                                    <i class="fe fe-plus"></i> {{ __('Buat Baru') }}
                                </a>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th width="50">ID</th>
                                        <th>Judul</th>
                                        <th width="100">Kategori</th>
                                        <th width="100">Status</th>
                                        <th width="150">Tanggal Publish</th>
                                        <th width="150">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($posts as $post)
                                        <tr>
                                            <td>{{ $post->id }}</td>
                                            <td>
                                                {{ $post->title }}
                                                <br><small class="text-muted">{{ $post->slug }}</small>
                                            </td>
                                            <td>
                                                <span class="badge badge-{{ $post->category == 'news' ? 'info' : 'warning' }}">
                                                    {{ $post->category == 'news' ? 'Berita' : 'Kegiatan' }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="badge badge-{{ $post->status == 'published' ? 'success' : 'secondary' }}">
                                                    {{ ucfirst($post->status) }}
                                                </span>
                                            </td>
                                            <td>{{ $post->published_at?->format('d M Y H:i') }}</td>
                                            <td>
                                                <a wire:navigate href="{{ route('posts.edit', $post->id) }}" class="btn btn-sm btn-primary">
                                                    <i class="fe fe-edit"></i>
                                                </a>
                                                <button wire:click="delete({{ $post->id }})" wire:confirm="Yakin hapus post ini?" class="btn btn-sm btn-danger">
                                                    <i class="fe fe-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="6" class="text-center">Tidak ada data</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-3">
                            {{ $posts->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
