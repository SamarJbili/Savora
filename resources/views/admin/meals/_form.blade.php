{{-- Shared by create & edit. $meal is optional. --}}
@php $m = $meal ?? []; @endphp
<form action="#" method="POST" enctype="multipart/form-data" data-demo-form data-redirect="{{ route('admin.meals.index') }}" data-message="Meal saved (demo)." novalidate>
    @csrf
    <div class="row g-4">
        <div class="col-lg-8"><div class="panel">
            <div class="row g-3">
                <div class="col-12"><label class="form-label" for="name">Meal name</label><input class="form-control" id="name" name="name" value="{{ $m['name'] ?? '' }}" required></div>
                <div class="col-12"><label class="form-label" for="description">Description</label><textarea class="form-control" id="description" name="description" rows="4" required>{{ $m['description'] ?? '' }}</textarea></div>
                <div class="col-md-4"><label class="form-label" for="restaurant_id">Restaurant</label>
                    <select class="form-select" id="restaurant_id" name="restaurant_id" required><option value="">Select…</option>@foreach ($restaurants as $r)<option value="{{ $r['id'] }}" @selected(($m['restaurant_id'] ?? null) == $r['id'])>{{ $r['name'] }}</option>@endforeach</select></div>
                <div class="col-md-4"><label class="form-label" for="category">Category</label>
                    <select class="form-select" id="category" name="category" required>@foreach ($categories as $c)<option @selected(($m['category'] ?? '') === $c)>{{ $c }}</option>@endforeach</select></div>
                <div class="col-md-4"><label class="form-label" for="price">Price (TND)</label><input type="number" step="0.5" min="0" class="form-control" id="price" name="price" value="{{ $m['price'] ?? '' }}" required></div>
            </div>
        </div></div>
        <div class="col-lg-4">
            <div class="panel mb-4"><x-admin.image-upload name="image" label="Meal image" :current="isset($m['image']) ? [$m['image']] : []" /></div>
            <div class="panel">
                <div class="form-check form-switch mb-2"><input class="form-check-input" type="checkbox" id="available" name="available" @checked($m['available'] ?? true)><label class="form-check-label" for="available">Available on the menu</label></div>
                <div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="popular" name="popular" @checked($m['popular'] ?? false)><label class="form-check-label" for="popular">Mark as popular</label></div>
            </div>
            <div class="d-grid gap-2 mt-4"><button class="btn btn-accent py-2" type="submit"><i class="fa-solid fa-floppy-disk me-1"></i> Save meal</button><a href="{{ route('admin.meals.index') }}" class="btn btn-outline-green">Cancel</a></div>
        </div>
    </div>
</form>
