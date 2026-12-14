@php
    $document = $document ?? null;
    $isEdit = $isEdit ?? false;
    $formAction = $formAction ?? route('documents.store');
    $formMethod = $formMethod ?? 'POST';
    $submitLabel = $submitLabel ?? __('ui.documents.submit');
    $cancelLabel = $cancelLabel ?? __('ui.documents.cancel');
    $cancelUrl = $cancelUrl ?? route('documents.index');

    $oldAuthors = old('authors');

    if (! is_array($oldAuthors) || count($oldAuthors) === 0) {
        if ($document !== null) {
            $oldAuthors = $document->authors->map(fn ($author) => [
                'nama' => $author->nama,
                'email' => $author->email,
                'nim_nip' => $author->nim_nip,
                'jenis' => $author->jenis,
                'program_studi_id' => $author->program_studi_id,
                'instansi' => $author->instansi,
                'peran' => $author->pivot->peran ?? 'utama',
            ])->all();
        }

        if (! is_array($oldAuthors) || count($oldAuthors) === 0) {
            $oldAuthors = [
                [
                    'nama' => '',
                    'email' => '',
                    'nim_nip' => '',
                    'jenis' => 'mahasiswa',
                    'program_studi_id' => '',
                    'instansi' => '',
                    'peran' => 'utama',
                ],
            ];
        }
    }
@endphp

    <form
        action="{{ $formAction }}"
        method="POST"
        enctype="multipart/form-data"
        class="document-form"
    >
        @csrf

        @if ($formMethod !== 'POST')
            @method($formMethod)
        @endif

        {{-- 01 INFORMASI UTAMA --}}

        <section class="document-form-card">

            <div class="document-form-heading">
                <span class="document-step">01</span>
                <div>
                    <h2>{{ __('ui.documents.section_main') }}</h2>
                    <p>{{ __('ui.documents.section_main_description') }}</p>
                </div>
            </div>

            <div class="document-field">
                <label for="judul">
                    {{ __('ui.documents.title_label') }} <span>*</span>
                </label>

                <input
                    type="text"
                    id="judul"
                    name="judul"
                    value="{{ old('judul', $document?->judul) }}"
                    maxlength="500"
                    placeholder="{{ __('ui.documents.title_placeholder') }}"
                    required
                >

                @error('judul')
                    <small class="document-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="document-field">
                <label for="abstrak">{{ __('ui.documents.abstract_label') }}</label>

                <textarea
                    id="abstrak"
                    name="abstrak"
                    rows="5"
                    placeholder="{{ __('ui.documents.abstract_placeholder') }}"
                >{{ old('abstrak', $document?->abstrak) }}</textarea>

                @error('abstrak')
                    <small class="document-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="document-field">
                <label for="kata_kunci">{{ __('ui.documents.keywords_label') }}</label>

                <input
                    type="text"
                    id="kata_kunci"
                    name="kata_kunci"
                    value="{{ old('kata_kunci', $document?->kata_kunci) }}"
                    maxlength="500"
                    placeholder="{{ __('ui.documents.keywords_placeholder') }}"
                >

                @error('kata_kunci')
                    <small class="document-error">{{ $message }}</small>
                @enderror
            </div>

            <div class="document-field-grid">

                <div class="document-field">
                    <label for="category_id">
                        {{ __('ui.documents.category_label') }} <span>*</span>
                    </label>

                    <select
                        id="category_id"
                        name="category_id"
                        required
                    >
                        <option value="">{{ __('ui.documents.category_placeholder') }}</option>

                        @foreach ($categories as $category)
                            <option
                                value="{{ $category->id }}"
                                @selected(old('category_id', $document?->category_id) == $category->id)
                            >
                                {{ $category->nama }}
                            </option>
                        @endforeach
                    </select>

                    @error('category_id')
                        <small class="document-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="document-field">
                    <label for="program_studi_id">
                        {{ __('ui.documents.program_studi_label') }} <span>*</span>
                    </label>

                    <select
                        id="program_studi_id"
                        name="program_studi_id"
                        required
                    >
                        <option value="">{{ __('ui.documents.program_studi_placeholder') }}</option>

                        @foreach ($programStudis as $programStudi)
                            <option
                                value="{{ $programStudi->id }}"
                                @selected(old('program_studi_id', $document?->program_studi_id) == $programStudi->id)
                            >
                                {{ $programStudi->nama }}
                            </option>
                        @endforeach
                    </select>

                    @error('program_studi_id')
                        <small class="document-error">{{ $message }}</small>
                    @enderror
                </div>

            </div>

            <div class="document-field-grid document-field-grid-three">

                <div class="document-field">
                    <label for="tahun_terbit">
                        {{ __('ui.documents.year_label') }} <span>*</span>
                    </label>

                    <input
                        type="number"
                        id="tahun_terbit"
                        name="tahun_terbit"
                        value="{{ old('tahun_terbit', $document?->tahun_terbit ?? now()->year) }}"
                        min="1900"
                        max="{{ now()->year }}"
                        required
                    >

                    @error('tahun_terbit')
                        <small class="document-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="document-field">
                    <label for="bahasa">
                        {{ __('ui.documents.language_label') }} <span>*</span>
                    </label>

                    <select id="bahasa" name="bahasa" required>
                        <option value="">{{ __('ui.documents.language_placeholder') }}</option>

                        <option
                            value="indonesia"
                            @selected(old('bahasa', $document?->bahasa ?? 'indonesia') === 'indonesia')
                        >
                            {{ __('ui.common.indonesia') }}
                        </option>

                        <option
                            value="inggris"
                            @selected(old('bahasa', $document?->bahasa) === 'inggris')
                        >
                            {{ __('ui.common.english') }}
                        </option>

                        <option
                            value="arab"
                            @selected(old('bahasa', $document?->bahasa) === 'arab')
                        >
                            {{ __('ui.common.arabic') }}
                        </option>

                        <option
                            value="lainnya"
                            @selected(old('bahasa', $document?->bahasa) === 'lainnya')
                        >
                            {{ __('ui.common.other') }}
                        </option>
                    </select>

                    @error('bahasa')
                        <small class="document-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="document-field">
                    <label for="halaman">{{ __('ui.documents.pages_label') }}</label>

                    <input
                        type="number"
                        id="halaman"
                        name="halaman"
                        value="{{ old('halaman', $document?->halaman) }}"
                        min="1"
                        max="65535"
                        placeholder="{{ __('ui.documents.pages_placeholder') }}"
                    >

                    @error('halaman')
                        <small class="document-error">{{ $message }}</small>
                    @enderror
                </div>

            </div>
        </section>

        {{-- 02 INFORMASI PUBLIKASI --}}

        <section class="document-form-card">

            <div class="document-form-heading">
                <span class="document-step">02</span>
                <div>
                    <h2>{{ __('ui.documents.section_publication') }}</h2>
                    <p>{{ __('ui.documents.section_publication_description') }}</p>
                </div>
            </div>

            <div class="document-field-grid">

                <div class="document-field">
                    <label for="isbn_issn">{{ __('ui.documents.isbn_label') }}</label>

                    <input
                        type="text"
                        id="isbn_issn"
                        name="isbn_issn"
                        value="{{ old('isbn_issn', $document?->isbn_issn) }}"
                        maxlength="30"
                        placeholder="{{ __('ui.documents.isbn_placeholder') }}"
                    >

                    @error('isbn_issn')
                        <small class="document-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="document-field">
                    <label for="penerbit">{{ __('ui.documents.publisher_label') }}</label>

                    <input
                        type="text"
                        id="penerbit"
                        name="penerbit"
                        value="{{ old('penerbit', $document?->penerbit) }}"
                        maxlength="200"
                        placeholder="{{ __('ui.documents.publisher_placeholder') }}"
                    >

                    @error('penerbit')
                        <small class="document-error">{{ $message }}</small>
                    @enderror
                </div>

            </div>

            <div class="document-field-grid document-field-grid-three">

                <div class="document-field">
                    <label for="volume">{{ __('ui.documents.volume_label') }}</label>

                    <input
                        type="text"
                        id="volume"
                        name="volume"
                        value="{{ old('volume', $document?->volume) }}"
                        maxlength="20"
                        placeholder="{{ __('ui.documents.volume_label') }}"
                    >

                    @error('volume')
                        <small class="document-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="document-field">
                    <label for="nomor">{{ __('ui.documents.number_label') }}</label>

                    <input
                        type="text"
                        id="nomor"
                        name="nomor"
                        value="{{ old('nomor', $document?->nomor) }}"
                        maxlength="20"
                        placeholder="{{ __('ui.documents.number_label') }}"
                    >

                    @error('nomor')
                        <small class="document-error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="document-field">
                    <label for="doi">{{ __('ui.documents.doi_label') }}</label>

                    <input
                        type="text"
                        id="doi"
                        name="doi"
                        value="{{ old('doi', $document?->doi) }}"
                        maxlength="200"
                        placeholder="10.xxxx/xxxxx"
                    >

                    @error('doi')
                        <small class="document-error">{{ $message }}</small>
                    @enderror
                </div>

            </div>
        </section>

        {{-- 03 INFORMASI PENULIS --}}

        <section class="document-form-card">

            <div class="document-form-heading">
                <span class="document-step">03</span>
                <div>
                    <h2>{{ __('ui.documents.section_authors') }}</h2>
                    <p>
                        {{ __('ui.documents.section_authors_description') }}
                    </p>
                </div>
            </div>

            @error('authors')
                <small class="document-error">{{ $message }}</small>
            @enderror

            <div id="authors-container">

                @foreach ($oldAuthors as $index => $author)

                    @php
                        $defaultRole = $loop->first
                            ? 'utama'
                            : 'pendamping';
                    @endphp

                    <div class="document-author-card">

                        <div class="document-author-header">
                            <strong class="author-number">
                                {{ __('ui.documents.author_number', ['number' => $loop->iteration]) }}
                            </strong>

                            <button
                                type="button"
                                class="documents-btn documents-btn-light remove-author"
                            >
                                {{ __('ui.documents.remove_author') }}
                            </button>
                        </div>

                        <div class="document-field-grid">

                            <div class="document-field">
                                <label>{{ __('ui.documents.full_name') }} <span>*</span></label>

                                <input
                                    type="text"
                                    name="authors[{{ $index }}][nama]"
                                    value="{{ data_get($author, 'nama') }}"
                                    maxlength="200"
                                    required
                                >

                                @if ($errors->has('authors.'.$index.'.nama'))
                                    <small class="document-author-error">
                                        {{ $errors->first('authors.'.$index.'.nama') }}
                                    </small>
                                @endif
                            </div>

                            <div class="document-field">
                                <label>{{ __('ui.auth.email') }}</label>

                                <input
                                    type="email"
                                    name="authors[{{ $index }}][email]"
                                    value="{{ data_get($author, 'email') }}"
                                    maxlength="255"
                                >

                                @if ($errors->has('authors.'.$index.'.email'))
                                    <small class="document-author-error">
                                        {{ $errors->first('authors.'.$index.'.email') }}
                                    </small>
                                @endif
                            </div>

                        </div>

                        <div class="document-field-grid">

                            <div class="document-field">
                                <label>{{ __('ui.users.nim_nip') }}</label>

                                <input
                                    type="text"
                                    name="authors[{{ $index }}][nim_nip]"
                                    value="{{ data_get($author, 'nim_nip') }}"
                                    maxlength="30"
                                >
                            </div>

                            <div class="document-field">
                                <label>{{ __('ui.documents.author_type') }} <span>*</span></label>

                                <select
                                    name="authors[{{ $index }}][jenis]"
                                    required
                                >
                                    <option
                                        value="mahasiswa"
                                        @selected(data_get($author, 'jenis', 'mahasiswa') === 'mahasiswa')
                                    >
                                        {{ __('ui.documents.type_student') }}
                                    </option>

                                    <option
                                        value="dosen"
                                        @selected(data_get($author, 'jenis') === 'dosen')
                                    >
                                        {{ __('ui.documents.type_lecturer') }}
                                    </option>

                                    <option
                                        value="peneliti"
                                        @selected(data_get($author, 'jenis') === 'peneliti')
                                    >
                                        {{ __('ui.documents.type_researcher') }}
                                    </option>

                                    <option
                                        value="external"
                                        @selected(data_get($author, 'jenis') === 'external')
                                    >
                                        {{ __('ui.documents.type_external') }}
                                    </option>
                                </select>
                            </div>

                        </div>

                        <div class="document-field-grid">

                            <div class="document-field">
                                <label>{{ __('ui.documents.program_studi_label') }}</label>

                                <select
                                    name="authors[{{ $index }}][program_studi_id]"
                                >
                                    <option value="">{{ __('ui.documents.program_studi_placeholder') }}</option>

                                    @foreach ($programStudis as $programStudi)
                                        <option
                                            value="{{ $programStudi->id }}"
                                            @selected(data_get($author, 'program_studi_id') == $programStudi->id)
                                        >
                                            {{ $programStudi->nama }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="document-field">
                                <label>{{ __('ui.documents.institution') }}</label>

                                <input
                                    type="text"
                                    name="authors[{{ $index }}][instansi]"
                                    value="{{ data_get($author, 'instansi') }}"
                                    maxlength="200"
                                    placeholder="{{ __('ui.documents.institution_placeholder') }}"
                                >
                            </div>

                        </div>

                        <div class="document-field">
                            <label>{{ __('ui.documents.author_role') }} <span>*</span></label>

                            <select
                                name="authors[{{ $index }}][peran]"
                                required
                            >
                                <option
                                    value="utama"
                                    @selected(data_get($author, 'peran', $defaultRole) === 'utama')
                                >
                                    {{ __('ui.documents.role_utama') }}
                                </option>

                                <option
                                    value="pendamping"
                                    @selected(data_get($author, 'peran', $defaultRole) === 'pendamping')
                                >
                                    {{ __('ui.documents.role_pendamping') }}
                                </option>

                                <option
                                    value="pembimbing"
                                    @selected(data_get($author, 'peran', $defaultRole) === 'pembimbing')
                                >
                                    {{ __('ui.documents.role_pembimbing') }}
                                </option>

                                <option
                                    value="penguji"
                                    @selected(data_get($author, 'peran', $defaultRole) === 'penguji')
                                >
                                    {{ __('ui.documents.role_penguji') }}
                                </option>
                            </select>
                        </div>

                    </div>

                @endforeach

            </div>

            <div class="document-author-actions">
                <button
                    type="button"
                    id="add-author"
                    class="documents-btn documents-btn-light"
                >
                    {{ __('ui.documents.add_author') }}
                </button>
            </div>

            <p class="document-security-note">
                {{ __('ui.documents.authors_note') }}
            </p>

        </section>

        {{-- TEMPLATE PENULIS BARU --}}

        <template id="author-template">

            <div class="document-author-card">

                <div class="document-author-header">
                    <strong class="author-number">{{ __('ui.documents.author_number_generic') }}</strong>

                    <button
                        type="button"
                        class="documents-btn documents-btn-light remove-author"
                    >
                        {{ __('ui.documents.remove_author') }}
                    </button>
                </div>

                <div class="document-field-grid">

                    <div class="document-field">
                        <label>{{ __('ui.documents.full_name') }} <span>*</span></label>

                        <input
                            type="text"
                            name="authors[__INDEX__][nama]"
                            maxlength="200"
                            required
                        >
                    </div>

                    <div class="document-field">
                        <label>{{ __('ui.auth.email') }}</label>

                        <input
                            type="email"
                            name="authors[__INDEX__][email]"
                            maxlength="255"
                        >
                    </div>

                </div>

                <div class="document-field-grid">

                    <div class="document-field">
                        <label>{{ __('ui.users.nim_nip') }}</label>

                        <input
                            type="text"
                            name="authors[__INDEX__][nim_nip]"
                            maxlength="30"
                        >
                    </div>

                    <div class="document-field">
                        <label>{{ __('ui.documents.author_type') }} <span>*</span></label>

                        <select
                            name="authors[__INDEX__][jenis]"
                            required
                        >
                            <option value="mahasiswa">{{ __('ui.documents.type_student') }}</option>
                            <option value="dosen">{{ __('ui.documents.type_lecturer') }}</option>
                            <option value="peneliti">{{ __('ui.documents.type_researcher') }}</option>
                            <option value="external">{{ __('ui.documents.type_external') }}</option>
                        </select>
                    </div>

                </div>

                <div class="document-field-grid">

                    <div class="document-field">
                        <label>{{ __('ui.documents.program_studi_label') }}</label>

                        <select
                            name="authors[__INDEX__][program_studi_id]"
                        >
                            <option value="">{{ __('ui.documents.program_studi_placeholder') }}</option>

                            @foreach ($programStudis as $programStudi)
                                <option value="{{ $programStudi->id }}">
                                    {{ $programStudi->nama }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="document-field">
                        <label>{{ __('ui.documents.institution') }}</label>

                        <input
                            type="text"
                            name="authors[__INDEX__][instansi]"
                            maxlength="200"
                            placeholder="{{ __('ui.documents.institution_placeholder') }}"
                        >
                    </div>

                </div>

                <div class="document-field">
                    <label>{{ __('ui.documents.author_role') }} <span>*</span></label>

                    <select
                        name="authors[__INDEX__][peran]"
                        required
                    >
                        <option value="utama">{{ __('ui.documents.role_utama') }}</option>
                        <option value="pendamping" selected>{{ __('ui.documents.role_pendamping') }}</option>
                        <option value="pembimbing">{{ __('ui.documents.role_pembimbing') }}</option>
                        <option value="penguji">{{ __('ui.documents.role_penguji') }}</option>
                    </select>
                </div>

            </div>

        </template>

        {{-- 04 UNGGAH PDF --}}

        <section class="document-form-card">

            <div class="document-form-heading">
                <span class="document-step">04</span>
                <div>
                    <h2>{{ $isEdit ? __('ui.documents.section_file') : __('ui.documents.section_file_upload') }}</h2>
                    <p>
                        {{ $isEdit
                            ? __('ui.documents.section_file_edit_description')
                            : __('ui.documents.section_file_upload_description') }}
                    </p>
                </div>
            </div>

            @if ($isEdit)
                <div class="document-current-file">
                    <strong>{{ __('ui.documents.current_file') }}</strong>
                    <span>{{ basename($document->file_path) }}</span>
                    <small>
                        {{ number_format(($document->file_size ?? 0) / 1024, 0, ',', '.') }} KB
                    </small>
                </div>
            @endif

            <div class="document-upload-area">

                <div class="document-upload-icon">PDF</div>

                <div>
                    <label
                        for="file"
                        class="document-upload-title"
                    >
                        {{ $isEdit ? __('ui.documents.choose_replacement') : __('ui.documents.choose_file') }}
                    </label>

                    <p>
                        {{ $isEdit
                            ? __('ui.documents.replacement_hint')
                            : __('ui.documents.upload_hint') }}
                    </p>
                </div>

                <input
                    type="file"
                    id="file"
                    name="file"
                    accept=".pdf,application/pdf"
                    @required(! $isEdit)
                >

                @error('file')
                    <small class="document-error">{{ $message }}</small>
                @enderror

            </div>

            <p class="document-security-note">
                {{ __('ui.documents.file_security_note') }}
            </p>

        </section>

        {{-- TOMBOL FORMULIR --}}

        <div class="document-form-actions">

            <a
                href="{{ $cancelUrl }}"
                class="documents-btn documents-btn-light"
            >
                {{ $cancelLabel }}
            </a>

            <button
                type="submit"
                class="documents-btn documents-btn-primary"
            >
                {{ $submitLabel }}
            </button>

        </div>

    </form>
