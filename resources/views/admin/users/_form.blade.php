@php
    $isEdit = isset($user) && $user->exists;
    $currentRole = old('role', $user->role ?? 'mahasiswa');
    $currentProdi = (string) old('program_studi_id', $user->program_studi_id ?? '');
    $lastAdmin = $isLastAdmin ?? false;
@endphp

<form method="POST"
      action="{{ $isEdit ? route('admin.users.update', $user) : route('admin.users.store') }}"
      class="user-form-card"
      novalidate>
    @csrf
    @if ($isEdit)
        @method('PUT')
    @endif

    @if ($isEdit)
        <div class="user-edit-meta">
            <span><strong>ID</strong> #{{ $user->id }}</span>
            <span><strong>{{ __('ui.users.created_at') }}</strong> {{ $user->created_at?->format('d/m/Y H:i') ?? '—' }}</span>
            <span><strong>{{ __('ui.users.updated_at') }}</strong> {{ $user->updated_at?->format('d/m/Y H:i') ?? '—' }}</span>
        </div>
    @endif

    <section class="user-form-section" aria-labelledby="section-identitas">
        <div class="user-form-section-head">
            <h2 id="section-identitas">{{ __('ui.users.identity_section') }}</h2>
            <p>{{ __('ui.users.identity_description') }}</p>
        </div>

        <div class="user-form-grid">
            <div class="form-field">
                <label for="name">{{ __('ui.auth.full_name') }} <span class="req" aria-hidden="true">*</span></label>
                <input id="name" name="name" type="text" maxlength="255" required autocomplete="name"
                       value="{{ old('name', $user->name ?? '') }}"
                       @class(['is-invalid' => $errors->has('name')])
                       @error('name') aria-invalid="true" aria-describedby="name-error" @enderror>
                @error('name')
                    <p class="field-error" id="name-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-field">
                <label for="email">{{ __('ui.auth.email') }} <span class="req" aria-hidden="true">*</span></label>
                <input id="email" name="email" type="email" maxlength="255" required autocomplete="email"
                       value="{{ old('email', $user->email ?? '') }}"
                       @class(['is-invalid' => $errors->has('email')])
                       @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                @error('email')
                    <p class="field-error" id="email-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-field">
                <label for="role">{{ __('ui.users.role') }} <span class="req" aria-hidden="true">*</span></label>
                <select id="role" name="role" required
                        @class(['is-invalid' => $errors->has('role')])
                        @error('role') aria-invalid="true" aria-describedby="role-error" @enderror>
                    @foreach (\App\Models\User::ROLE_LABELS as $value => $label)
                        <option value="{{ $value }}" @selected($currentRole === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <p class="form-hint">{{ __('ui.users.role_hint') }}</p>
                @if ($lastAdmin)
                    <p class="form-note form-note-warn">
                        {{ __('ui.users.role_last_admin') }}
                    </p>
                @endif
                @error('role')
                    <p class="field-error" id="role-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-field">
                <label for="nim_nip">{{ __('ui.users.nim_nip') }}</label>
                <input id="nim_nip" name="nim_nip" type="text" maxlength="30" inputmode="numeric"
                       value="{{ old('nim_nip', $user->nim_nip ?? '') }}"
                       @class(['is-invalid' => $errors->has('nim_nip')])
                       @error('nim_nip') aria-invalid="true" aria-describedby="nim-nip-error" @enderror>
                <p class="form-hint">{{ __('ui.users.nim_nip_hint') }}</p>
                @error('nim_nip')
                    <p class="field-error" id="nim-nip-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-field form-field-full">
                <label for="program_studi_id">{{ __('ui.users.program_studi') }}</label>
                <select id="program_studi_id" name="program_studi_id"
                        @class(['is-invalid' => $errors->has('program_studi_id')])
                        @error('program_studi_id') aria-invalid="true" aria-describedby="prodi-error" @enderror>
                    <option value="">{{ __('ui.users.no_prodi') }}</option>
                    @foreach ($programStudiList as $prodi)
                        <option value="{{ $prodi->id }}" @selected($currentProdi === (string) $prodi->id)>
                            {{ $prodi->nama }}@if ($prodi->singkatan) ({{ $prodi->singkatan }})@endif — {{ $prodi->jenjang }}
                        </option>
                    @endforeach
                </select>
                <p class="form-hint">{{ __('ui.users.prodi_hint') }}</p>
                @error('program_studi_id')
                    <p class="field-error" id="prodi-error">{{ $message }}</p>
                @enderror
            </div>
        </div>
    </section>

    <section class="user-form-section" aria-labelledby="section-keamanan">
        <div class="user-form-section-head">
            <h2 id="section-keamanan">{{ __('ui.users.security_section') }}</h2>
            <p>
                @if ($isEdit)
                    {{ __('ui.users.password_optional_hint') }}
                @else
                    {{ __('ui.users.password_create_hint') }}
                @endif
            </p>
        </div>

        <div class="user-form-grid">
            <div class="form-field">
                <label for="password">
                    {{ __('ui.auth.password') }}
                    @if (! $isEdit)
                        <span class="req" aria-hidden="true">*</span>
                    @endif
                </label>
                <input id="password" name="password" type="password" minlength="8"
                       autocomplete="new-password"
                       @if (! $isEdit) required @endif
                       @class(['is-invalid' => $errors->has('password')])
                       @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                @error('password')
                    <p class="field-error" id="password-error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-field">
                <label for="password_confirmation">
                    {{ __('ui.auth.password_confirmation') }}
                    @if (! $isEdit)
                        <span class="req" aria-hidden="true">*</span>
                    @endif
                </label>
                <input id="password_confirmation" name="password_confirmation" type="password" minlength="8"
                       autocomplete="new-password"
                       @if (! $isEdit) required @endif>
            </div>
        </div>

        <p class="form-note">
            {{ __('ui.users.password_hash_note') }}
        </p>
    </section>

    <div class="user-form-actions">
        <button type="submit" class="user-btn user-btn-gold">
            {{ $isEdit ? __('ui.users.update') : __('ui.users.create_button') }}
        </button>
        <a href="{{ route('admin.users.index') }}" class="user-btn user-btn-ghost">{{ __('ui.users.cancel') }}</a>
    </div>
</form>
