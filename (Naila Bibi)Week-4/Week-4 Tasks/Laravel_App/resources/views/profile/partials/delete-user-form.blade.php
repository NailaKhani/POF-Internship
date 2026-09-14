<div>
    <p style="color:var(--text-secondary);font-size:0.9rem;margin-bottom:20px;">
        Once your account is deleted, all of its resources and data will be permanently deleted.
        Please download any data you wish to retain before deleting your account.
    </p>

    <button type="button" class="btn-delete" style="padding:10px 24px;border-radius:10px;font-size:0.9rem;" data-bs-toggle="modal" data-bs-target="#deleteModal">
        <i class="bi bi-trash3"></i> Delete My Account
    </button>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="background:#0f0f23;border:1px solid rgba(255,107,107,0.3);border-radius:16px;">
            <div class="modal-header" style="border-bottom:1px solid rgba(255,255,255,0.08);">
                <h5 class="modal-title" style="color:#ff6b6b;" id="deleteModalLabel">
                    <i class="bi bi-exclamation-triangle-fill"></i> Confirm Account Deletion
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p style="color:var(--text-secondary);margin-bottom:16px;">
                    Are you sure you want to delete your account? This action <strong style="color:#ff6b6b;">cannot be undone</strong>. Please enter your password to confirm.
                </p>
                <form method="post" action="{{ route('profile.destroy') }}" id="deleteForm" class="form-glass">
                    @csrf
                    @method('delete')
                    <div class="mb-3">
                        <label class="form-label">Your Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Enter your password" required>
                        @if($errors->userDeletion->get('password'))
                            <div class="form-error">{{ implode(', ', $errors->userDeletion->get('password')) }}</div>
                        @endif
                    </div>
            </div>
            <div class="modal-footer" style="border-top:1px solid rgba(255,255,255,0.08);">
                <button type="button" class="btn-glass" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" form="deleteForm" class="btn-delete" style="padding:8px 20px;border-radius:8px;">
                    <i class="bi bi-trash3"></i> Yes, Delete Account
                </button>
            </div>
                </form>
        </div>
    </div>
</div>
