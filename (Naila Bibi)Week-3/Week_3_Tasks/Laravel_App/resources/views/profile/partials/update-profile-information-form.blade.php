<form id="send-verification" method="post" action="{{ route('verification.send') }}">@csrf</form>

<form method="post" action="{{ route('profile.update') }}" class="form-glass">
    @csrf
    @method('patch')

    <div class="mb-3">
        <label class="form-label">Name</label>
        <input id="name" name="name" type="text" class="form-control" value="{{ old('name', $user->name) }}" required autofocus>
        @if($errors->get('name'))<div class="form-error">{{ implode(', ', $errors->get('name')) }}</div>@endif
    </div>

    <div class="mb-3">
        <label class="form-label">Email</label>
        <input id="email" name="email" type="email" class="form-control" value="{{ old('email', $user->email) }}" required>
        @if($errors->get('email'))<div class="form-error">{{ implode(', ', $errors->get('email')) }}</div>@endif
    </div>

    <div class="d-flex align-items-center gap-3 mt-4">
        <button type="submit" class="btn-accent"><i class="bi bi-check-lg"></i> Save Changes</button>
        @if(session('status') === 'profile-updated')
            <span style="color:#4ade80;font-size:0.85rem;"><i class="bi bi-check-circle"></i> Saved successfully!</span>
        @endif
    </div>
</form>
