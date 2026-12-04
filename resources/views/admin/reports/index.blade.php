@extends('layouts.app')
@section('title', 'Signalements')
@section('content')
<div class="space-y-6">
    <div class="flex flex-wrap items-end justify-between gap-3"><h1 class="text-3xl font-semibold">Signalements</h1>
        <form method="GET"><select name="status" onchange="this.form.submit()" class="rounded border px-3 py-2"><option value="">Tous</option><option value="pending" @selected($status === 'pending')>En attente</option><option value="resolved" @selected($status === 'resolved')>Résolus</option><option value="dismissed" @selected($status === 'dismissed')>Rejetés</option></select></form>
    </div>
    @forelse ($reports as $report)
        <article class="rounded border bg-white p-4 space-y-2">
            <p><strong>{{ $report->status }}</strong> · signalé par {{ $report->user->name }} · {{ $report->created_at->format('d/m/Y H:i') }}</p>
            <p>Motif : {{ $report->reason }}</p>
            @if ($report->review)
                <p class="text-sm">Avis de {{ $report->review->user->name }} sur {{ $report->review->media->title }}{{ $report->review->trashed() ? ' (supprimé)' : '' }}</p>
                @if ($report->review->content)<p>{{ $report->review->content }}</p>@endif
                @if ($report->status === 'pending')
                    <div class="flex flex-wrap gap-2"><form method="POST" action="{{ route('admin.reports.update', $report) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="resolved"><button class="rounded bg-emerald-700 px-3 py-1 text-white">Résoudre</button></form>
                    <form method="POST" action="{{ route('admin.reports.update', $report) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="dismissed"><button class="rounded border px-3 py-1">Rejeter</button></form>
                    @if (! $report->review->trashed())<form method="POST" action="{{ route('admin.reviews.destroy', $report->review) }}">@csrf @method('DELETE')<button class="rounded bg-red-700 px-3 py-1 text-white">Supprimer l’avis</button></form>@endif</div>
                @endif
            @else <p>Avis introuvable.</p>@endif
        </article>
    @empty <p>Aucun signalement.</p>@endforelse
    {{ $reports->links() }}
</div>
@endsection
