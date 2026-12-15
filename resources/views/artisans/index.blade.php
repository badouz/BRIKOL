
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>BRIKOL - Artisans</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #F5F5ED;
            color: #17251E;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background: #F5F5ED;
            border-bottom: 1px solid #e5e5dc;
            padding: 22px 0;
        }

        .logo {
            font-size: 28px;
            font-weight: 900;
            color: #17251E;
        }

        .logo span {
            color: #28664E;
        }

        .main-title {
            font-size: 38px;
            font-weight: 800;
            color: #17251E;
        }

        .subtitle {
            color: #78847b;
        }

        .search-card {
            background: white;
            border: 1px solid #e6e8df;
            border-radius: 22px;
            padding: 28px;
            box-shadow: 0 5px 20px rgba(23,37,30,.04);
        }

        .form-control, .form-select {
            border: 1px solid #e0e4dc;
            border-radius: 12px;
            padding: 12px;
        }

        .form-control:focus, .form-select:focus {
            border-color: #28664E;
            box-shadow: 0 0 0 3px #dce9d8;
        }

        .btn-green {
            background: #28664E;
            color: white;
            border-radius: 12px;
            padding: 12px 25px;
            font-weight: bold;
            border: none;
        }

        .btn-green:hover {
            background: #17251E;
            color: white;
        }

        .btn-reset {
            background: #DCE9D8;
            color: #28664E;
            border-radius: 12px;
            padding: 12px 20px;
            text-decoration: none;
            font-weight: bold;
        }

        .artisan-card {
            background: white;
            border: 1px solid #e8e9e1;
            border-radius: 20px;
            padding: 25px;
            height: 100%;
            transition: .3s;
        }

        .artisan-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(23,37,30,.08);
        }

        .avatar {
            width: 55px;
            height: 55px;
            background: #DCE9D8;
            color: #28664E;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            font-weight: bold;
        }

        .badge-category {
            background: #DCE9D8;
            color: #28664E;
            padding: 7px 12px;
            border-radius: 20px;
            font-weight: 600;
        }

        .section-title {
            font-weight: 800;
            color: #17251E;
        }

        .empty-box {
            background: white;
            border-radius: 20px;
            padding: 45px;
            text-align: center;
            color: #78847b;
        }

        footer {
            color: #78847b;
            border-top: 1px solid #e5e5dc;
        }
    </style>
</head>

<body>

<!-- Navbar -->
<nav class="navbar">
    <div class="container d-flex justify-content-between align-items-center">
        <a href="/" class="logo text-decoration-none">
            BRIKOL<span>.</span>
        </a>

        <span class="fw-semibold">Annuaire des artisans</span>

        <a href="/" class="btn-reset">Accueil</a>
    </div>
</nav>

<div class="container py-5">

    <!-- Header -->
    <div class="mb-4">
        <span class="badge-category">● Les talents locaux</span>

        <h1 class="main-title mt-3">
            Trouvez le bon artisan.
        </h1>

        <p class="subtitle fs-5">
            Découvrez les professionnels près de chez vous.
        </p>
    </div>

    <!-- Search and filters -->
    <div class="search-card mb-5">

        <form method="GET" action="{{ url('/artisans') }}">

            <div class="row g-3">

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Nom ou métier
                    </label>
                    <input type="text" name="search"
                        class="form-control"
                        placeholder="Ex: Plombier..."
                        value="{{ request('search') }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Quartier
                    </label>
                    <input type="text" name="quartier"
                        class="form-control"
                        placeholder="Nom du quartier"
                        value="{{ request('quartier') }}">
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Catégorie
                    </label>
                    <select name="category" class="form-select">
                        <option value="">Toutes les catégories</option>

                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ request('category') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Note minimum
                    </label>
                    <select name="rating" class="form-select">
                        <option value="">Toutes les notes</option>

                        @foreach([1,2,3,4,5] as $rating)
                            <option value="{{ $rating }}"
                                {{ request('rating') == $rating ? 'selected' : '' }}>
                                {{ $rating }} étoiles
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label fw-semibold">
                        Prix maximum
                    </label>
                    <input type="number" name="max_price"
                        class="form-control"
                        placeholder="Prix en DH"
                        min="0"
                        value="{{ request('max_price') }}">
                </div>

                <div class="col-md-6 d-flex align-items-center">
                    <div class="form-check mt-4">
                        <input type="checkbox"
                            name="available"
                            value="1"
                            id="available"
                            class="form-check-input"
                            {{ request('available') == '1' ? 'checked' : '' }}>

                        <label for="available" class="form-check-label">
                            Artisans disponibles
                        </label>
                    </div>
                </div>

                <div class="col-12 d-flex gap-2 flex-wrap">
                    <button type="submit" class="btn-green">
                        Trouver un artisan →
                    </button>

                    <a href="{{ url('/artisans') }}" class="btn-reset">
                        Réinitialiser
                    </a>
                </div>

            </div>
        </form>
    </div>

    <!-- Artisan list -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="section-title">Nos artisans</h2>

        <span class="badge-category">
            {{ $artisans->total() }} résultats
        </span>
    </div>

    <div class="row g-4">

        @forelse($artisans as $artisan)

            <div class="col-md-6 col-lg-4">

                <div class="artisan-card">

                    <div class="d-flex align-items-center gap-3 mb-3">

                        <div class="avatar">
                            {{ strtoupper(substr($artisan->user?->name ?? 'A', 0, 1)) }}
                        </div>

                        <div>
                            <h5 class="fw-bold mb-1">
                                {{ $artisan->user?->name ?? 'Nom non disponible' }}
                            </h5>

                            <span class="subtitle">
                                {{ $artisan->metier }}
                            </span>
                        </div>

                    </div>

                    <hr>

                    <p>
                        <strong>Expérience :</strong>
                        {{ $artisan->experience }}
                    </p>

                    <p class="subtitle">
                        {{ $artisan->description }}
                    </p>

                    <div class="mb-3">
                        @foreach($artisan->categories as $category)
                            <span class="badge-category">
                                {{ $category->name }}
                            </span>
                        @endforeach
                    </div>

                    <div class="fw-bold" style="color:#28664E">
                        ★ {{ $artisan->average_rating ?? 0 }}/5
                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">
                <div class="empty-box">
                    <div class="fs-1 mb-3">⌕</div>
                    <h4 class="section-title">
                        Aucun artisan trouvé
                    </h4>
                    <p>
                        Aucun professionnel ne correspond à votre recherche.
                    </p>
                </div>
            </div>

        @endforelse

    </div>

    <!-- Pagination -->
    <div class="mt-5">
        {{ $artisans->links() }}
    </div>

</div>

<footer class="text-center py-4 mt-5">
    © {{ date('Y') }} BRIKOL - Tous droits réservés.
</footer>

</body>
</html>
