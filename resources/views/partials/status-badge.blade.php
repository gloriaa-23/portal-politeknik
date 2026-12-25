@if ($internship->is_open)
    <span class="badge-open">
        <span class="h-1.5 w-1.5 rounded-full bg-success" aria-hidden="true"></span>
        Tersedia
    </span>
@else
    <span class="badge-closed">
        <span class="h-1.5 w-1.5 rounded-full bg-error" aria-hidden="true"></span>
        Ditutup
    </span>
@endif
