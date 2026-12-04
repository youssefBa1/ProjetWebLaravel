@extends('layouts.app')
@section('title', 'Modifier le produit')
@section('content')
<div class="max-w-xl space-y-5"><h1 class="text-3xl font-semibold">Modifier le produit</h1><form method="POST" action="{{ route('admin.products.update',$product) }}" class="space-y-4 rounded border bg-white p-5">@csrf @method('PUT')@include('admin.products.form')<button class="rounded bg-slate-900 px-4 py-2 text-white">Enregistrer</button></form></div>
@endsection
