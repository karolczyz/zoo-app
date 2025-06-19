<div class="modal fade" id="markAsUsedModal{{ $ticket->id }}" tabindex="-1" aria-labelledby="markAsUsedModalLabel{{ $ticket->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.tickets.mark-as-used', $ticket) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-header">
                    <h5 class="modal-title" id="markAsUsedModalLabel{{ $ticket->id }}">Oznacz bilet jako wykorzystany</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info">
                        <i class="bi bi-info-circle-fill me-2"></i>
                        Czy na pewno chcesz oznaczyć ten bilet jako wykorzystany?
                    </div>

                    <div class="card mt-3">
                        <div class="card-body">
                            <h6 class="card-subtitle mb-2 text-muted">Dane biletu</h6>
                            <ul class="list-group list-group-flush">
                                <li class="list-group-item d-flex justify-content-between">
                                    <span>Właściciel:</span>
                                    <span class="fw-bold">{{ $ticket->firstname }} {{ $ticket->lastname }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between">
                                    <span>Typ biletu:</span>
                                    <span class="fw-bold">{{ $ticket->ticketType->name }}</span>
                                </li>
                                <li class="list-group-item d-flex justify-content-between">
                                    <span>Ważność:</span>
                                    <span class="fw-bold">
                                        {{ is_string($ticket->valid_from) ? $ticket->valid_from : $ticket->valid_from->format('d.m.Y') }} -
                                        {{ is_string($ticket->valid_until) ? $ticket->valid_until : $ticket->valid_until->format('d.m.Y') }}
                                    </span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Anuluj</button>
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle me-1"></i>Potwierdź wykorzystanie
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
