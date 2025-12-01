<div class="content-wrapper">
    <div class="container">
        <div class="col-xl-12 mb-4 text-center">
            <h2 class="text-titlecase bold">LIST ALAT</h2>

            <!-- Tombol Filter Sorting -->
            <div class="mb-3 text-end">
                <a href="?sort=asc" class="btn btn-outline-primary btn-sm">Harga Termurah</a>
                <a href="?sort=desc" class="btn btn-outline-primary btn-sm">Harga Termahal</a>
                <a href="?sort=az" class="btn btn-outline-success btn-sm">Nama A-Z</a>
                <a href="?sort=za" class="btn btn-outline-success btn-sm">Nama Z-A</a>
            </div>

        </div>

        <div class="card shadow p-4">
            <div class="row">
                @foreach ($lihat as $lht)
                    <div class="col-md-3 mb-4">
                        <div class="card h-100 shadow-sm">

                            <img src="{{ $lht['image_url'] ?? $lht->image_url }}" alt="..." class="card-img-top">

                            <div class="card-body">
                                <h5 class="card-title">{{ $lht['name'] ?? $lht->name }}</h5>
                                <p class="card-text text-muted">{{ $lht['description'] ?? $lht->description }}</p>
                                <p class="card-text">
                                    <strong>Harga:</strong> Rp
                                    {{ number_format($lht['price_per_day'] ?? $lht->price_per_day, 0, ',', '.') }}
                                </p>
                            </div>

                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </div>
</div>
