<div class="modal fade" id="deleteReservationModal{{ $reservation->id }}" tabindex="-1" aria-labelledby="deleteReservationModalLabel{{ $reservation->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.reservations.destroy', $reservation->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-header">
                    <h5 class="modal-title text-danger" id="deleteReservationModalLabel{{ $reservation->id }}">Usuń rezerwację</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        <strong>Uwaga!</strong> Ta operacja jest nieodwracalna.
                    </div>
                    <p>Czy na pewno chcesz usunąć rezerwację <strong>#{{ $reservation->id }}</strong> dla użytkownika <strong>{{ $reservation->user->firstname }} {{ $reservation->user->lastname }}</strong> z dnia <strong>{{ \Carbon\Carbon::parse($reservation->visit_date)->format('d.m.Y') }}</strong>?</p>

                    @if($reservation->guide_requested && $reservation->joinedGroupReservation)
                        <div class="alert alert-warning">
                            <i class="bi bi-info-circle-fill me-2"></i>
                            <strong>Informacja:</strong> Ta rezerwacja jest częścią grupy z przewodnikiem. Usunięcie zwiększy dostępną pojemność grupy.
                        </div>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Anuluj</button>
                    <button type="submit" class="btn btn-danger">Usuń rezerwację</button>
                </div>
            </form>
        </div>
    </div>
</div>
