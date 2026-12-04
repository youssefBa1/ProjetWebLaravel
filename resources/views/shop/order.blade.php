@extends('layouts.app')
@section('title', 'Commande')
@section('content')
<div class="space-y-5"><h1 class="text-3xl font-semibold">Commande #{{ $order->id }}</h1><p>Statut : {{ $order->status }}</p>@foreach($order->items as $item)<div class="rounded border bg-white p-4">{{ $item->product->name }} · {{ $item->quantity }} × {{ number_format($item->unit_price,2,',',' ') }} €</div>@endforeach<h2 class="text-xl font-semibold">Total : {{ number_format($order->total,2,',',' ') }} €</h2></div>
@endsection
