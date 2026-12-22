{{-- Shared create/edit form for equipment. Expects $equipment (new or existing). --}}

@include('admin.partials.form-errors')

<div class="row g-4">

    {{-- Left column --}}
    <div class="col-lg-8">

        <div class="card shadow-sm mb-4">
            <div class="card-header fw-semibold">Basic Details</div>
            <div class="card-body">

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" value="{{ old('name', $equipment->name) }}" required
                           maxlength="255" placeholder="e.g. WH6-18 18kg Washer" class="form-control @error('name') is-invalid @enderror">
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Page URL</label>
                    @if ($equipment->exists)
                    <input type="text" value="/equipment/{{ $equipment->category }}/{{ $equipment->slug }}" class="form-control bg-light" readonly>
                    <div class="form-text text-muted small">Fixed, so existing links keep working. Changing the category moves the page to that category.</div>
                    @else
                    <div class="form-text text-muted small mt-0">Created from the name (WH6-18 Washer → wh6-18-washer). It cannot be changed later.</div>
                    @endif
                </div>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Category <span class="text-danger">*</span></label>
                        <select name="category" required
                                class="form-select @error('category') is-invalid @enderror">
                            @unless ($equipment->exists)<option value="">Select category</option>@endunless
                            @foreach (\App\Models\Equipment::CATEGORIES as $val => $label)
                            <option value="{{ $val }}" {{ old('category', $equipment->category) === $val ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold small">Capacity</label>
                        <input type="text" name="capacity" value="{{ old('capacity', $equipment->capacity) }}"
                               maxlength="100" class="form-control" placeholder="e.g. 18kg">
                    </div>
                </div>

                <div class="mt-3">
                    <label class="form-label fw-semibold small">Summary</label>
                    <textarea name="summary" rows="4"
                              class="form-control @error('summary') is-invalid @enderror">{{ old('summary', $equipment->summary) }}</textarea>
                    @error('summary')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-header fw-semibold d-flex justify-content-between align-items-center">
                Specifications
                <button type="button" class="btn btn-sm btn-outline-secondary" id="add-spec-group"><i class="bi bi-plus-lg me-1"></i> Add section</button>
            </div>
            <div class="card-body">
                <input type="hidden" name="specs" id="specs-json" value="{{ old('specs', json_encode($equipment->specs ?: new stdClass)) }}">
                @error('specs')<div class="alert alert-danger small py-2">{{ $message }}</div>@enderror
                <div id="specs-groups"></div>
                <p class="text-muted small mb-0" id="specs-empty-hint">No specifications yet. Click “Add section”, for example “Main specification”, then add its rows.</p>
            </div>
        </div>

    </div>

    {{-- Right column --}}
    <div class="col-lg-4">

        <div class="card shadow-sm mb-4">
            <div class="card-header fw-semibold">Publish</div>
            <div class="card-body">
                <div class="form-check form-switch mb-3">
                    <input type="hidden" name="is_active" value="0">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="is_active"
                           {{ old('is_active', $equipment->is_active ? '1' : '0') === '1' ? 'checked' : '' }}>
                    <label class="form-check-label fw-semibold small" for="is_active">Active (visible on site)</label>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Sort Order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $equipment->sort_order) }}"
                           class="form-control @error('sort_order') is-invalid @enderror" min="0" max="9999">
                    @error('sort_order')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div class="form-text text-muted small">Only the order in this admin list and in the related equipment picker.</div>
                </div>
                <button type="submit" class="btn btn-warning w-100 fw-bold">
                    <i class="bi bi-save me-1"></i> {{ $equipment->exists ? 'Save Changes' : 'Save Equipment' }}
                </button>
            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-header fw-semibold">Product Image</div>
            <div class="card-body">
                @if ($equipment->image_path)
                <div class="mb-2">
                    <img src="{{ $equipment->image_url }}"
                         alt="{{ $equipment->name }}"
                         class="img-fluid rounded" style="max-height:150px;">
                    <div class="form-text text-muted small mt-1">Current image. Upload a new one to replace it.</div>
                </div>
                @endif
                <input type="file" name="image" id="image-input" accept="image/jpeg,image/png,image/webp"
                       class="form-control @error('image') is-invalid @enderror">
                @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <div class="form-text text-muted small">JPG, PNG or WebP. Max 2MB.</div>
                <div id="image-preview" class="mt-2 d-none">
                    <img id="image-preview-img" src="" alt="Preview" class="img-fluid rounded" style="max-height:150px;">
                </div>
            </div>
        </div>

        @if ($equipment->exists)
        @php $card = $equipment->site_card; @endphp
        <div class="card shadow-sm mb-4">
            <div class="card-header fw-semibold">On the category page</div>
            <div class="card-body small">
                @if ($card)
                    @if (! empty($card['img']))
                    <img src="{{ $card['img'] }}" alt="{{ $card['card'] }}" class="img-fluid rounded border bg-white mb-2" style="max-height:150px;object-fit:contain;">
                    @endif
                    <div class="text-muted">Card</div>
                    <div class="fw-semibold mb-2">{{ $card['card'] }}@unless ($card['own']) <span class="fw-normal text-muted">(this size is listed inside it)</span>@endunless</div>
                    <div class="text-muted">Range</div>
                    <div class="fw-semibold mb-2">{{ $card['range'] }}</div>
                    <div class="text-muted mb-1">Tags</div>
                    <div>
                        @forelse ($card['tags'] as $tag)
                        <span class="badge rounded-pill text-bg-light border fw-normal">{{ $tag }}</span>
                        @empty
                        <span class="text-muted">—</span>
                        @endforelse
                    </div>
                @else
                    <span class="text-muted">Not in the category page's product list (no card of its own).</span>
                @endif
                <div class="form-text text-muted small mt-2">Read-only — range and tags are set in the site code.</div>
            </div>
        </div>

        @endif

        <div class="card shadow-sm">
            <div class="card-header fw-semibold">Sectors</div>
            <div class="card-body">
                @php $currentSectors = old('sectors', $equipment->sectors ?? []); @endphp
                <p class="form-text text-muted small mt-0">For your reference: not shown on the site.</p>
                @foreach (['Healthcare', 'Hospitality', 'Care Facilities', 'Commercial'] as $sector)
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="sectors[]"
                           value="{{ $sector }}" id="sector_{{ Str::slug($sector) }}"
                           {{ in_array($sector, $currentSectors) ? 'checked' : '' }}>
                    <label class="form-check-label small" for="sector_{{ Str::slug($sector) }}">{{ $sector }}</label>
                </div>
                @endforeach
            </div>
        </div>

    </div>
</div>

@push('scripts')
<script>
(function () {
    // Specifications: sections (e.g. "Main specification") with label/value rows, as on the product page.
    // The boxes themselves hold the text; the hidden field gets a copy on every change.
    var groups = document.getElementById('specs-groups'), input = document.getElementById('specs-json'), hint = document.getElementById('specs-empty-hint');

    function el(tag, className, props) { return Object.assign(document.createElement(tag), { className: className }, props || {}); }
    function removeButton(label) {
        var b = el('button', 'btn btn-sm btn-outline-danger', { type: 'button', title: label });
        b.dataset.remove = '';
        b.setAttribute('aria-label', label);
        b.append(el('i', 'bi bi-x'));
        return b;
    }
    function addRow(group, label, value) {
        var row = el('div', 'input-group input-group-sm mb-2');
        row.dataset.item = 'row';
        row.append(
            el('input', 'form-control', { type: 'text', placeholder: 'Label (e.g. Capacity)', value: label || '' }),
            el('input', 'form-control', { type: 'text', placeholder: 'Value (e.g. 18 kg)', value: value || '' }),
            removeButton('Remove row'));
        group.querySelector('[data-rows]').append(row);
        return row;
    }
    function addGroup(title) {
        var group = el('div', 'border rounded p-3 mb-3'), head = el('div', 'input-group mb-2'), rows = el('div', '');
        group.dataset.item = 'group';
        rows.dataset.rows = '';
        head.append(el('input', 'form-control fw-semibold', { type: 'text', placeholder: 'Section title (e.g. Main specification)', value: title || '' }), removeButton('Remove section'));
        var add = el('button', 'btn btn-sm btn-outline-secondary', { type: 'button', textContent: 'Add row' });
        add.dataset.addRow = '';
        group.append(head, rows, add);
        groups.append(group);
        return group;
    }
    function sync() {
        var specs = [];
        groups.querySelectorAll('[data-item=group]').forEach(function (group) {
            var rows = [];
            group.querySelectorAll('[data-item=row]').forEach(function (row) {
                var boxes = row.querySelectorAll('input');
                rows.push([boxes[0].value, boxes[1].value]);
            });
            specs.push([group.querySelector('input').value, rows]);
        });
        input.value = JSON.stringify(specs);
        hint.classList.toggle('d-none', specs.length > 0);
    }

    // Saved specs come as {section: {label: value}}; after a validation error, as the pairs written by sync().
    var saved = {};
    try { saved = JSON.parse(input.value) || {}; } catch (e) {}
    (Array.isArray(saved) ? saved : Object.entries(saved)).forEach(function (entry) {
        var group = addGroup(entry[0]);
        (Array.isArray(entry[1]) ? entry[1] : Object.entries(entry[1])).forEach(function (row) { addRow(group, row[0], row[1]); });
    });
    sync();

    groups.addEventListener('input', sync);
    groups.addEventListener('click', function (e) {
        var remove = e.target.closest('[data-remove]'), add = e.target.closest('[data-add-row]');
        if (remove) remove.closest('[data-item]').remove();
        if (add) addRow(add.closest('[data-item=group]')).querySelector('input').focus();
        if (remove || add) sync();
    });
    document.getElementById('add-spec-group').addEventListener('click', function () {
        var group = addGroup();
        addRow(group);
        group.querySelector('input').focus();
        sync();
    });

    document.getElementById('image-input').addEventListener('change', function () {
        if (this.files && this.files[0]) {
            document.getElementById('image-preview-img').src = URL.createObjectURL(this.files[0]);
            document.getElementById('image-preview').classList.remove('d-none');
        }
    });
})();
</script>
@endpush
