<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier une catégorie - Admin BRIKOL</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f6f7f8; color: #1f2937; margin: 0; padding: 24px; }
        .container { max-width: 640px; margin: 0 auto; background: #fff; padding: 24px; border-radius: 8px; box-shadow: 0 1px 4px rgba(0,0,0,0.08); }
        h1 { margin-top: 0; font-size: 22px; }
        .field { margin-bottom: 14px; }
        label { display: block; font-size: 14px; font-weight: 600; margin-bottom: 6px; }
        input[type="text"], input[type="number"], select { width: 100%; box-sizing: border-box; padding: 9px 12px; border: 1px solid #d1d5db; border-radius: 6px; font-size: 14px; }
        .checkbox-row { display: flex; align-items: center; gap: 8px; margin-bottom: 18px; }
        .checkbox-row label { margin: 0; font-weight: normal; }
        .btn { display: inline-block; padding: 9px 16px; border-radius: 6px; text-decoration: none; font-size: 14px; border: none; cursor: pointer; }
        .btn-primary { background: #14532d; color: #fff; }
        .btn-secondary { background: #e5e7eb; color: #111827; }
        .errors { background: #fee2e2; color: #991b1b; padding: 12px 16px; border-radius: 6px; margin-bottom: 16px; font-size: 14px; }
    </style>
</head>
<body>
<div class="container">
    <h1>Modifier la catégorie</h1>

    @if ($errors->any())
        <div class="errors">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.categories.update', $category) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="field">
            <label for="name_fr">Nom en français *</label>
            <input type="text" id="name_fr" name="name_fr" value="{{ old('name_fr', $category->name_fr) }}" required>
        </div>

        <div class="field">
            <label for="name_ar">Nom en arabe</label>
            <input type="text" id="name_ar" name="name_ar" value="{{ old('name_ar', $category->name_ar) }}" dir="rtl">
        </div>

        <div class="field">
            <label for="slug">Slug</label>
            <input type="text" id="slug" name="slug" value="{{ old('slug', $category->slug) }}">
        </div>

        <div class="field">
            <label for="icon">Icône</label>
            <input type="text" id="icon" name="icon" value="{{ old('icon', $category->icon) }}">
        </div>

        <div class="field">
            <label for="parent_id">Catégorie parente</label>
            <select id="parent_id" name="parent_id">
                <option value="">Aucune (catégorie principale)</option>
                @foreach ($parentCategories as $parent)
                    <option value="{{ $parent->id }}" @selected(old('parent_id', $category->parent_id) == $parent->id)>
                        {{ $parent->name_fr }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="field">
            <label for="display_order">Ordre d'affichage *</label>
            <input type="number" id="display_order" name="display_order" value="{{ old('display_order', $category->display_order) }}" min="0" required>
        </div>

        <div class="checkbox-row">
            <input type="checkbox" id="active" name="active" value="1" @checked(old('active', $category->active))>
            <label for="active">Catégorie active</label>
        </div>

        <button type="submit" class="btn btn-primary">Mettre à jour</button>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
</body>
</html>