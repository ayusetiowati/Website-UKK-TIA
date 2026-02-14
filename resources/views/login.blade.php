<!-- Bootstrap Icons -->
<link rel="stylesheet"
href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<!-- LOGIN MODAL -->
<div class="modal fade" id="loginModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 shadow">

            <div class="modal-header">
                <h5 class="modal-title">Login Sistem</h5>
                <button type="button" class="btn-close"
                        data-bs-dismiss="modal"></button>
            </div>

            <form method="POST" action="{{ route('login.submit') }}">
                @csrf

                <div class="modal-body">

                    {{-- ERROR MESSAGE --}}
                    @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    {{-- USERNAME --}}
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text"
                               name="login"
                               class="form-control"
                               value="{{ old('login') }}"
                               placeholder="Masukkan username"
                               required>
                    </div>

                    {{-- PASSWORD --}}
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <div class="input-group">
                            <input type="password"
                                   name="password"
                                   id="password"
                                   class="form-control"
                                   placeholder="Masukkan password"
                                   required>

                            <button type="button"
                                    class="btn btn-outline-secondary"
                                    onclick="togglePassword()">
                                <i class="bi bi-eye"
                                   id="toggleIcon"></i>
                            </button>
                        </div>
                    </div>

                </div>

                <div class="modal-footer">
                    <button type="submit"
                            class="btn btn-primary w-100">
                        Login
                    </button>
                </div>

            </form>

        </div>
    </div>
</div>

<!-- TOGGLE PASSWORD -->
<script>
function togglePassword() {
    const password = document.getElementById('password');
    const icon = document.getElementById('toggleIcon');

    if (password.type === 'password') {
        password.type = 'text';
        icon.classList.remove('bi-eye');
        icon.classList.add('bi-eye-slash');
    } else {
        password.type = 'password';
        icon.classList.remove('bi-eye-slash');
        icon.classList.add('bi-eye');
    }
}
</script>

<!-- AUTO OPEN MODAL IF ERROR -->
@if(session('error'))
<script>
document.addEventListener('DOMContentLoaded', function () {
    var loginModal = new bootstrap.Modal(
        document.getElementById('loginModal')
    );
    loginModal.show();
});
</script>
@endif
