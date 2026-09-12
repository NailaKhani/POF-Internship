<form method="post" action="{{ route('password.update') }}" class="form-glass">
    @csrf
    @method('put')

    <div class="mb-3">
        <label class="form-label">Current Password</label>
        <input id="update_password_current_password" name="current_password" type="password" class="form-control" autocomplete="current-password">
        @if($errors->updatePassword->get('current_password'))
            <div class="form-error">{{ implode(', ', $errors->updatePassword->get('current_password')) }}</div>
        @endif
    </div>

    <div class="mb-3">
        <label class="form-label">New Password</label>
        <input id="update_password_password" name="password" type="password" class="form-control" autocomplete="new-password">
        @if($errors->updatePassword->get('password'))
            <div class="form-error">{{ implode(', ', $errors->updatePassword->get('password')) }}</div>
        @endif
    </div>

    <div class="mb-3">
        <label class="form-label">Confirm Password</label>
        <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="form-control" autocomplete="new-password">
        @if($errors->updatePassword->get('password_confirmation'))
            <div class="form-error">{{ implode(', ', $errors->updatePassword->get('password_confirmation')) }}</div>
        @endif
    </div>

    <div class="d-flex align-items-center gap-3 mt-4">
        <button type="submit" class="btn-accent"><i class="bi bi-shield-lock"></i> Update Password</button>
        @if(session('status') === 'password-updated')
            <span style="color:#4ade80;font-size:0.85rem;"><i class="bi bi-check-circle"></i> Password updated!</span>
        @endif
    </div>
</form>
