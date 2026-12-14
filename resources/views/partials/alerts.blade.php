@if (session('success'))
    <div class="alert alert-success" role="status" aria-live="polite">
        {{ session('success') }}
    </div>
@elseif (session('status'))
    <div class="alert alert-success" role="status" aria-live="polite">
        {{ session('status') }}
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger" role="alert" aria-live="assertive">
        Periksa kembali input Anda.
    </div>
@endif
