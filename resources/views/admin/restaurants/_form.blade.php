{{-- Shared by create & edit. $restaurant is optional. TODO backend: action, method (POST/PUT), @csrf --}}
@php $r = $restaurant ?? []; @endphp
<form action="#" method="POST" enctype="multipart/form-data" data-demo-form data-redirect="{{ route('admin.restaurants.index') }}" data-message="Restaurant saved (demo)." novalidate>
    @csrf
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="panel mb-4">
                <h5 class="mb-3">General information</h5>
                <div class="row g-3">
                    <div class="col-md-8"><label class="form-label" for="name">Restaurant name</label><input class="form-control" id="name" name="name" value="{{ $r['name'] ?? '' }}" required></div>
                    <div class="col-md-4"><label class="form-label" for="cuisine">Cuisine type</label><input class="form-control" id="cuisine" name="cuisine" value="{{ $r['cuisine'] ?? '' }}" required></div>
                    <div class="col-12"><label class="form-label" for="description">Description</label><textarea class="form-control" id="description" name="description" rows="4" required>{{ $r['description'] ?? '' }}</textarea></div>
                </div>
            </div>
            <div class="panel mb-4">
                <h5 class="mb-3">Location &amp; contact</h5>
                <div class="row g-3">
                    <div class="col-md-4"><label class="form-label" for="city">City</label><input class="form-control" id="city" name="city" value="{{ $r['city'] ?? '' }}" required></div>
                    <div class="col-md-8"><label class="form-label" for="address">Address</label><input class="form-control" id="address" name="address" value="{{ $r['address'] ?? '' }}" required></div>
                    <div class="col-md-6"><label class="form-label" for="phone">Phone</label><input class="form-control" id="phone" name="phone" value="{{ $r['phone'] ?? '' }}" required></div>
                    <div class="col-md-6"><label class="form-label" for="email">Email</label><input type="email" class="form-control" id="email" name="email" value="{{ $r['email'] ?? '' }}" required></div>
                </div>
            </div>
            <div class="panel">
                <h5 class="mb-3">Opening hours</h5>
                @php $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday']; @endphp
                @foreach ($days as $i => $day)
                    <div class="row g-2 align-items-center mb-2">
                        <div class="col-4 col-md-3"><strong>{{ $day }}</strong></div>
                        <div class="col-4 col-md-3"><input type="time" class="form-control form-control-sm" name="hours[{{ $day }}][open]" value="{{ $i < 4 ? '12:00' : '11:00' }}"></div>
                        <div class="col-4 col-md-3"><input type="time" class="form-control form-control-sm" name="hours[{{ $day }}][close]" value="{{ $i < 4 ? '23:00' : '00:00' }}"></div>
                        <div class="col-12 col-md-3"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="hours[{{ $day }}][open_day]" checked><label class="form-check-label small">Open</label></div></div>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="col-lg-4">
            <div class="panel mb-4">
                <h5 class="mb-3">Images</h5>
                <x-admin.image-upload name="images" label="Restaurant photos" :multiple="true" :current="isset($r['image']) ? array_merge([$r['image']], $r['gallery'] ?? []) : []" />
            </div>
            <div class="panel">
                <h5 class="mb-3">Publication</h5>
                <label class="form-label" for="status">Status</label>
                <select class="form-select mb-3" id="status" name="status"><option value="active" @selected(($r['status'] ?? 'active') === 'active')>Active</option><option value="inactive" @selected(($r['status'] ?? '') === 'inactive')>Inactive</option></select>
                <label class="form-label" for="price_range">Price range</label>
                <select class="form-select" id="price_range" name="price_range">@foreach (['$', '$$', '$$$'] as $p)<option @selected(($r['price_range'] ?? '$$') === $p)>{{ $p }}</option>@endforeach</select>
            </div>
            <div class="d-grid gap-2 mt-4"><button class="btn btn-accent py-2" type="submit"><i class="fa-solid fa-floppy-disk me-1"></i> Save restaurant</button><a href="{{ route('admin.restaurants.index') }}" class="btn btn-outline-green">Cancel</a></div>
        </div>
    </div>
</form>
