<div class="modal fade" id="deleteTicketModal{{ $ticket->id }}" tabindex="-1" aria-labelledby="deleteTicketModalLabel{{ $ticket->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('admin.tickets.destroy', $ticket) }}" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-header">
                    <h5 class="modal-title" id="deleteTicketModalLabel{{ $ticket->id }}">Potwierdź usunięcie</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-danger">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        Czy na pewno chcesz usunąć ten bilet?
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
                                <li class="list-group-item d-flex justify-content-between">
                                    <span>Ilość / Cena:</span>
                                    <span class="fw-bold">{{ $ticket->quantity }} szt. / {{ number_format($ticket->price, 2) }} zł</span>
                                </li>
                            </ul>
                        </div>
                    </div>

                    <p class="text-danger mt-3 mb-0">Ta operacja nie może zostać cofnięta.</p>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Anuluj</button>
                    <button type="submit" class="btn btn-danger">Usuń bilet</button>
                </div>
            </form>
        </div>
    </div>
</div>
