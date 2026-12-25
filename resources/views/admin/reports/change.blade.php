@if($change === null)
    <span class="text-muted" style="font-size: 0.72rem;">Belum ada data periode sebelumnya</span>
@else
    <span class="{{ $change >= 0 ? 'text-success' : 'text-danger' }} fw-semibold" style="font-size: 0.72rem;">
        <i class="fa-solid {{ $change >= 0 ? 'fa-arrow-trend-up' : 'fa-arrow-trend-down' }} me-1"></i> {{ $change >= 0 ? '+' : '' }}{{ $change }}% dibanding periode sebelumnya
    </span>
@endif
