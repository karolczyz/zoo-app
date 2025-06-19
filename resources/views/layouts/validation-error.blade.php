@if ($errors->any())
<div class="toast-container position-fixed top-0 end-0 p-3">
    <div class="toast show" role="alert" aria-live="assertive" aria-atomic="true" data-bs-autohide="true" data-bs-delay="10000">
        <div class="toast-header bg-warning text-dark">
            <i class="bi bi-exclamation-circle-fill me-2"></i>
            <strong class="me-auto">Błędy formularza</strong>
            <small>teraz</small>
            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
        <div class="toast-body">
            <ul class="list-unstyled mb-0">
                @foreach ($errors->all() as $error)
                    <li class="d-flex align-items-center mb-2">
                        <i class="bi bi-dot text-danger me-2 fs-5"></i>
                        {{ $error }}
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const toastElList = document.querySelectorAll('.toast');
        toastElList.forEach(toastEl => {
            const toast = new bootstrap.Toast(toastEl, {
                autohide: true,
                delay: 10000
            });
        });
    });
</script>
@endif
