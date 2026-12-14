<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catégories - Admin BRIKOL</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f6f7f8; color: #1f2937; margin: 0; padding: 24px; }
        .container { max-width: 1000px; margin: 0 auto; background: #fff; padding: 24px; border-radius: 8px; box-shadow: 0 1px 4px rgba(0,0,0,0.08); }
        .top-bar { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-bottom: 20px; flex-wrap: wrap; }
        h1 { margin: 0; font-size: 22px; }
        .btn { display: inline-block; padding: 8px 14px; border-radius: 6px; text-decoration: none; font-size: 14px; border: none; cursor: pointer; }
        .btn-primary { background: #14532d; color: #fff; }
        .btn-secondary { background: #e5e7eb; color: #111827; }
        .btn-toggle { background: #fef3c7; color: #92400e; }
        .alert { padding: 12px 16px; background: #dcfce7; color: #166534; border-radius: 6px; margin-bottom: 16px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px 12px; border-bottom: 1px solid #e5e7eb; text-align: left; font-size: 14px; }
        th { background: #f9fafb; font-weight: 600; }
        .badge-on { background: #dcfce7; color: #166534; padding: 3px 8px; border-radius: 999px; font-size: 12px; }
        .badge-off { background: #fee2e2; color: #991b1b; padding: 3px 8px; border-radius: 999px; font-size: 12px; }
        .actions { display: flex; gap: 8px; align-items: center; }
        form { display: inline; margin: 0; }
    </style>
</head>
<body>
<div class="container">
    <div class="top-bar">
        <h1>Gestion des catégories (T03)</h1>
        <div class="actions">
            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">Tableau de bord</a>
            <a href="{{ route('admin.categories.create') }}" class="btn btn-primary">+ Nouvelle catégorie</a>
        </div>
    </div>

    @if (session('status'))
        <div class="alert">{{ session('status') }}</div>
    @endif

    <table>
        <thead>
        <tr>
            <th>Ordre</th>
            <th>Nom (FR)</th>
            <th>Nom (AR)</th>
            <th>Parent</th>
            <th>Icône</th>
            <th>État</th>
            <th>Actions</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($categories as $category)
            <tr>
                <td>{{ $category->display_order }}</td>
                <td>{{ $category->name_fr }}</td>
                <td dir="rtl">{{ $category->name_ar ?? '—' }}</td>
                <td>{{ $category->parent?->name_fr ?? '—' }}</td>
                <td>{{ $category->icon ?? '—' }}</td>
                <td>
                    @if ($category->active)
                        <span class="badge-on">Active</span>
                    @else
                        <span class="badge-off">Désactivée</span>
                    @endif
                </td>
                <td>
                    <div class="actions">
                        <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-secondary">Modifier</a>
                        <form action="{{ route('admin.categories.toggle', $category) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-toggle">
                                {{ $category->active ? 'Désactiver' : 'Activer' }}
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7">Aucune catégorie enregistrée pour le moment.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>
</body>
</html>