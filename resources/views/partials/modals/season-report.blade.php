<div class="modal fade" id="modalReporteSeason" tabindex="-1" aria-labelledby="modalReporteSeasonLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-fullscreen-sm-down">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalReporteSeasonLabel">Reporte Season</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
            </div>
            <div class="modal-body">
                <div class="text-center mb-3">
                    <h4 class="mb-1">Total de ligas ganadas</h4>
                    <div class="text-muted fw-bold">Season {{ $season }}</div>
                </div>
                <p class="text-muted small mb-2">Cada fecha con pleitos registrados cuenta como una liga. El primer lugar del Reporte del Dia suma 1 liga ganada, considerando todos los encuentros de esa fecha y sus mismos desempates.</p>
                <div class="table-responsive">
                    <table class="table table-sm table-striped align-middle daily-ranking-table" id="seasonReportTable">
                        <thead>
                            <tr><th>#</th><th>Jugador</th><th>Total de ligas ganadas</th></tr>
                        </thead>
                        <tbody>
                            @forelse ($seasonLeagueWins as $row)
                                <tr @class(['daily-ranking-leader' => $loop->first, 'daily-ranking-runner-up' => $loop->iteration === 2, 'daily-ranking-third' => $loop->iteration === 3])>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        @if ($seasonReportImages[$row['id']] ?? null)
                                            <img src="{{ $seasonReportImages[$row['id']] }}" alt="Personaje de {{ $row['nombre'] }}" class="daily-ranking-character" loading="lazy">
                                        @endif
                                        <span class="daily-ranking-name">{{ $row['nombre'] }}</span>
                                    </td>
                                    <td>{{ $row['ligas_ganadas'] }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-center text-muted">No hay ligas registradas para esta temporada.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <div class="daily-report-actions">
                    <button type="button" class="btn btn-outline-success" id="seasonReportShareButton">Compartir</button>
                    <button type="button" class="btn btn-outline-primary" id="seasonReportImageButton">Exportar JPG</button>
                    <button type="button" class="btn btn-outline-dark" id="seasonReportPrintButton">PDF / Imprimir</button>
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cerrar</button>
                </div>
            </div>
        </div>
    </div>
</div>
