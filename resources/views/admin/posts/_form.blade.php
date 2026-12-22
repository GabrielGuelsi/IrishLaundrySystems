{{-- Shared create/edit form for articles and guides. Expects $post (new or existing). --}}

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/trix@2.1.15/dist/trix.css">
<style>
    trix-toolbar .trix-button--icon-code,
    trix-toolbar .trix-button--icon-strike { display: none; }
    trix-editor { min-height: 360px; background: #fff; }
    trix-editor h1 { font-size: 1.4rem; font-weight: 700; }
    trix-editor .attachment__metadata-container { display: none; }
    trix-editor .attachment img { max-width: 100%; height: auto; }
    .char-count { font-size: .75rem; }
</style>

@if ($errors->any())
<div class="alert alert-danger">
    <i class="bi bi-exclamation-triangle me-1"></i> Please check the highlighted fields.
    <ul class="mb-0 small mt-1">
        @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
    </ul>
</div>
@endif

<div class="row g-4">

    {{-- Left column --}}
    <div class="col-lg-8">

        <div class="card shadow-sm mb-4">
            <div class="card-header fw-semibold">Content</div>
            <div class="card-body">

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Title <span class="text-danger">*</span></label>
                    <input type="text" name="title" id="title-input" value="{{ old('title', $post->title) }}" required maxlength="255"
                           class="form-control @error('title') is-invalid @enderror"
                           placeholder="e.g. How laundry works inside a hotel">
                    @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Page URL</label>
                    <div class="input-group">
                        <span class="input-group-text small text-muted">/resources/</span>
                        <input type="text" name="slug" id="slug-input" value="{{ old('slug', $post->slug) }}" maxlength="255"
                               class="form-control @error('slug') is-invalid @enderror"
                               placeholder="created from the title if left empty" pattern="[a-z0-9]+(-[a-z0-9]+)*">
                        @error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-text small">Lowercase letters, numbers and hyphens. Avoid changing it once published: links to the old address will stop working.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Summary (excerpt)</label>
                    <textarea name="excerpt" rows="3" maxlength="1000"
                              class="form-control @error('excerpt') is-invalid @enderror"
                              placeholder="One or two sentences shown on the Resources page card and under the title.">{{ old('excerpt', $post->excerpt) }}</textarea>
                    @error('excerpt')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div>
                    <label class="form-label fw-semibold small">Body</label>
                    <input type="hidden" name="body" id="body-input" value="{{ old('body') ?? \App\Support\HtmlSanitizer::forEditor($post->body) }}">
                    <trix-editor input="body-input" class="form-control @error('body') is-invalid @enderror"></trix-editor>
                    @error('body')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    <div class="form-text small">
                        Use the <strong>T</strong> button for section headings, plus bold, italic, links, quotes and lists.
                        Add a picture with the paperclip button or drag it into the text (JPG, PNG or WebP, max 4 MB, about 1600 px wide is enough), then click the picture, click “Describe the picture” under it and type what it shows: search engines and screen readers use it.
                        To link to another page of the site, use the link button with its address, for example <code>/equipment/tumble-dryers</code>.
                        Formatting pasted from Word or other sites is cleaned automatically when you save.
                        For a guide that is only a PDF, the body can stay empty.
                    </div>
                </div>

            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-header fw-semibold">Search engines (SEO)</div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold small d-flex justify-content-between">
                        <span>Meta title</span>
                        <span class="char-count text-muted" data-count-for="meta_title" data-max="60"></span>
                    </label>
                    <input type="text" name="meta_title" value="{{ old('meta_title', $post->meta_title) }}" maxlength="255"
                           class="form-control @error('meta_title') is-invalid @enderror"
                           placeholder="If empty: “Title | Irish Laundry Systems”">
                    @error('meta_title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div class="form-text small">The blue link in Google results. Aim for 50–60 characters, main keyword first.</div>
                </div>
                <div>
                    <label class="form-label fw-semibold small d-flex justify-content-between">
                        <span>Meta description</span>
                        <span class="char-count text-muted" data-count-for="meta_description" data-max="160"></span>
                    </label>
                    <textarea name="meta_description" rows="2" maxlength="500"
                              class="form-control @error('meta_description') is-invalid @enderror"
                              placeholder="If empty, the summary is used.">{{ old('meta_description', $post->meta_description) }}</textarea>
                    @error('meta_description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div class="form-text small">The grey text under the link in Google results. Aim for 140–160 characters.</div>
                </div>
            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-header fw-semibold">Call to action <span class="text-muted fw-normal small">(optional)</span></div>
            <div class="card-body">
                <p class="small text-muted">A highlighted box after the text, with a button. Leave it empty to show only the usual enquiry form at the end of the page.</p>
                @foreach (['cta_heading' => ['Heading', 'e.g. Planning a new laundry room?', 255], 'cta_text' => ['Text', 'One sentence.', 500], 'cta_label' => ['Button text', 'e.g. Request an Assessment', 80], 'cta_url' => ['Button link', 'e.g. /request-assessment, https://… or #post-form for the form on the page', 500]] as $field => [$label, $hint, $max])
                <div class="mb-3">
                    <label class="form-label fw-semibold small" for="{{ $field }}">{{ $label }}</label>
                    <input type="text" id="{{ $field }}" name="{{ $field }}" value="{{ old($field, $post->$field) }}" maxlength="{{ $max }}" placeholder="{{ $hint }}" class="form-control @error($field) is-invalid @enderror">
                    @error($field)<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                @endforeach
            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-header fw-semibold">HubSpot form <span class="text-muted fw-normal small">(optional)</span></div>
            <div class="card-body">
                <textarea name="hubspot_form" rows="3" class="form-control font-monospace small @error('hubspot_form') is-invalid @enderror" placeholder="Paste the complete embed code from HubSpot (Share → Embed code)">{{ old('hubspot_form', $post->hubspot_form) }}</textarea>
                @error('hubspot_form')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <div class="form-text small">Shown on this page. When the guide asks for details before the download, this is the form visitors fill in. Only the form's identifiers are saved.</div>
            </div>
        </div>

    </div>

    {{-- Right column --}}
    <div class="col-lg-4">

        <div class="card shadow-sm mb-4">
            <div class="card-header fw-semibold">Publish</div>
            <div class="card-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold small">Type <span class="text-danger">*</span></label>
                    <select name="type" id="type-input" class="form-select @error('type') is-invalid @enderror" required>
                        @foreach (\App\Models\Post::TYPES as $val => $label)
                        <option value="{{ $val }}" {{ old('type', $post->type) === $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div class="form-text small">Guides show in the “ILS Guides” block at the top of the Resources page; articles under “Latest articles”.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small" for="post_category_id">Category</label>
                    <select name="post_category_id" id="post_category_id" class="form-select @error('post_category_id') is-invalid @enderror">
                        <option value="">None</option>
                        @foreach (\App\Models\PostCategory::orderBy('sort_order')->orderBy('name')->get() as $category)
                        <option value="{{ $category->id }}" @selected((string) old('post_category_id', $post->post_category_id) === (string) $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('post_category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div class="form-text small"><a href="{{ route('admin.categories.index') }}" target="_blank">Manage categories</a></div>
                </div>

                <div class="form-check form-switch mb-3">
                    <input type="hidden" name="is_published" value="0">
                    <input class="form-check-input" type="checkbox" name="is_published" value="1" id="is_published"
                           {{ old('is_published', $post->is_published ? '1' : '0') === '1' ? 'checked' : '' }}>
                    <label class="form-check-label fw-semibold small" for="is_published">Published (visible on the site)</label>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Publish date</label>
                    <input type="datetime-local" name="published_at"
                           value="{{ old('published_at', $post->published_at?->format('Y-m-d\TH:i')) }}"
                           class="form-control @error('published_at') is-invalid @enderror">
                    @error('published_at')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div class="form-text small">Leave empty to use the moment you publish. A future date keeps it hidden until then.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold small">Sort order</label>
                    <input type="number" name="sort_order" value="{{ old('sort_order', $post->sort_order ?? 0) }}" min="0" max="9999"
                           class="form-control @error('sort_order') is-invalid @enderror">
                    @error('sort_order')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    <div class="form-text small">Lower = first. The first guide is the large featured card. Same number: newest first.</div>
                </div>

                <button type="submit" class="btn btn-warning w-100 fw-bold">
                    <i class="bi bi-save me-1"></i> Save
                </button>
            </div>
        </div>

        <div class="card shadow-sm mb-4" id="pdf-card">
            <div class="card-header fw-semibold"><i class="bi bi-file-earmark-pdf text-danger me-1"></i> Guide PDF</div>
            <div class="card-body">
                @if ($post->file_url)
                <div class="mb-2 small">
                    Current file: <a href="{{ $post->file_url }}" target="_blank">{{ basename($post->file_path) }}</a>
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="remove_file" value="1" id="remove_file">
                    <label class="form-check-label small" for="remove_file">Remove the current PDF</label>
                </div>
                <label class="form-label fw-semibold small">Replace with a new PDF</label>
                @else
                <label class="form-label fw-semibold small">Upload PDF</label>
                @endif
                <input type="file" name="file" accept="application/pdf,.pdf"
                       class="form-control @error('file') is-invalid @enderror">
                @error('file')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <div class="form-text small">PDF only, max 20 MB. Uploading a new file replaces the old one (same page, same button).</div>
                <div class="form-check form-switch mt-3">
                    <input type="hidden" name="is_gated" value="0">
                    <input class="form-check-input" type="checkbox" name="is_gated" value="1" id="is_gated" @checked(old('is_gated', $post->is_gated ? '1' : '0') === '1')>
                    <label class="form-check-label small fw-semibold" for="is_gated">Ask for details before the download</label>
                </div>
                <div class="form-text small">Visitors fill in a short form first. Each request records which guide was requested.</div>
            </div>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-header fw-semibold">Cover image</div>
            <div class="card-body">
                @if ($post->cover_url)
                <img src="{{ $post->cover_url }}" alt="" class="img-fluid rounded border mb-2" style="max-height:150px;">
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="remove_cover" value="1" id="remove_cover">
                    <label class="form-check-label small" for="remove_cover">Remove the current image</label>
                </div>
                @endif
                <input type="file" name="cover_image" id="cover-input" accept="image/jpeg,image/png,image/webp"
                       class="form-control @error('cover_image') is-invalid @enderror">
                @error('cover_image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <div class="form-text small">JPG, PNG or WebP, max 4 MB. Landscape, about 1600×900 px works best.</div>
                <div id="cover-preview" class="mt-2 d-none">
                    <img src="" alt="Preview" class="img-fluid rounded" style="max-height:150px;">
                </div>
            </div>
        </div>

        @php
            $relatedPicked = (array) old('related_equipment', $post->related_equipment ?? []);
            $equipmentByCategory = \App\Models\Equipment::where('is_active', true)
                ->orderBy('sort_order')->orderBy('name')->get(['name', 'slug', 'category'])
                ->groupBy('category');
            $equipmentGroups = collect(\App\Models\Equipment::CATEGORIES + $equipmentByCategory->keys()->mapWithKeys(fn ($c) => [$c => $c])->all())
                ->filter(fn ($label, $cat) => $equipmentByCategory->has($cat));
        @endphp
        <div class="card shadow-sm mb-4">
            <div class="card-header fw-semibold"><i class="bi bi-box-seam me-1"></i> Related equipment</div>
            <div class="card-body">
                <select name="related_equipment[]" id="related-input" multiple size="12"
                        class="form-select form-select-sm @error('related_equipment') is-invalid @enderror @error('related_equipment.*') is-invalid @enderror">
                    @foreach ($equipmentGroups as $cat => $label)
                    <optgroup label="{{ $label }}">
                        @foreach ($equipmentByCategory[$cat] as $eq)
                        <option value="{{ $eq->slug }}" {{ in_array($eq->slug, $relatedPicked, true) ? 'selected' : '' }}>{{ $eq->name }} ({{ $eq->slug }})</option>
                        @endforeach
                    </optgroup>
                    @endforeach
                </select>
                @error('related_equipment')<div class="invalid-feedback">{{ $message }}</div>@enderror
                @error('related_equipment.*')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <div class="form-text small">
                    Optional, up to {{ \App\Models\Post::MAX_RELATED }}. Shown as product cards at the end of the page, above the enquiry form.
                    Hold <kbd>Ctrl</kbd> (<kbd>Cmd</kbd> on Mac) and click to pick several or to unselect one.
                    <span id="related-count" class="d-block mt-1"></span>
                </div>
            </div>
        </div>

    </div>
</div>

@push('scripts')
<script>
    // Trix: the heading button writes <h2> (the page already has the <h1> title). Pictures are uploaded
    // as soon as they are added; other files are refused.
    document.addEventListener('trix-before-initialize', function () {
        Trix.config.blockAttributes.heading1.tagName = 'h2';
        Trix.config.attachments.preview.caption = { name: false, size: false };
        Trix.config.lang.captionPlaceholder = 'Describe the picture (alt text)…';
    });
    document.addEventListener('trix-file-accept', function (e) {
        var ok = /^image\/(jpeg|png|webp)$/.test(e.file.type) && e.file.size <= 4 * 1024 * 1024;
        if (!ok) { e.preventDefault(); alert('Only JPG, PNG or WebP pictures up to 4 MB can be added to the text.'); }
    });
    var uploading = 0;
    document.addEventListener('trix-attachment-add', function (e) {
        var attachment = e.attachment;
        if (!attachment.file) return;
        var data = new FormData(), form = e.target.closest('form'), buttons = form.querySelectorAll('button[type=submit]');
        data.append('image', attachment.file);
        data.append('_token', form.querySelector('[name=_token]').value);
        // The article can't be saved while a picture is still on its way.
        uploading++;
        buttons.forEach(function (b) { b.disabled = true; });
        fetch(@json(route('admin.posts.images', [], false)), { method: 'POST', body: data, headers: { Accept: 'application/json' } })
            .then(function (r) { if (!r.ok) throw new Error(r.status); return r.json(); })
            .then(function (r) { attachment.setAttributes({ url: r.url }); })
            .catch(function () { attachment.remove(); alert('The picture could not be uploaded. Please try again.'); })
            .finally(function () { uploading--; buttons.forEach(function (b) { b.disabled = uploading > 0; }); });
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/trix@2.1.15/dist/trix.umd.min.js"></script>
<script>
(function () {
    // PDF card only for guides
    var type = document.getElementById('type-input'), pdf = document.getElementById('pdf-card');
    function syncType() { pdf.classList.toggle('d-none', type.value !== 'guide'); }
    type.addEventListener('change', syncType); syncType();

    // Character counters for the SEO fields
    document.querySelectorAll('[data-count-for]').forEach(function (el) {
        var field = document.querySelector('[name="' + el.dataset.countFor + '"]'), max = +el.dataset.max;
        function update() {
            var n = field.value.length;
            el.textContent = n + ' / ' + max;
            el.classList.toggle('text-danger', n > max);
        }
        field.addEventListener('input', update); update();
    });

    // Related equipment: at most MAX_RELATED picks
    var related = document.getElementById('related-input'), relatedCount = document.getElementById('related-count');
    var maxRelated = {{ \App\Models\Post::MAX_RELATED }}, lastValid = [];
    function picked() { return Array.prototype.filter.call(related.options, function (o) { return o.selected; }); }
    function syncRelated() {
        var sel = picked();
        if (sel.length > maxRelated) {
            Array.prototype.forEach.call(related.options, function (o) { o.selected = lastValid.indexOf(o.value) !== -1; });
            sel = picked();
            alert('You can pick up to ' + maxRelated + ' related products.');
        }
        lastValid = sel.map(function (o) { return o.value; });
        relatedCount.textContent = sel.length ? 'Selected (' + sel.length + '/' + maxRelated + '): ' + sel.map(function (o) { return o.text; }).join(', ') : 'None selected.';
    }
    related.addEventListener('change', syncRelated); syncRelated();

    // Cover preview
    var input = document.getElementById('cover-input'), box = document.getElementById('cover-preview');
    input.addEventListener('change', function () {
        if (input.files && input.files[0]) {
            box.querySelector('img').src = URL.createObjectURL(input.files[0]);
            box.classList.remove('d-none');
        }
    });
})();
</script>
@endpush
