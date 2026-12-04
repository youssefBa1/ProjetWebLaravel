@extends('layouts.app')
@section('title', 'Nouveau produit')
@section('content')
<div class="max-w-xl space-y-5"><h1 class="text-3xl font-semibold">Nouveau produit</h1><form method="POST" action="{{ route('admin.products.store') }}" class="space-y-4 rounded border bg-white p-5">@csrf@include('admin.products.form',['product'=>null])<button class="rounded bg-slate-900 px-4 py-2 text-white">Créer</button></form></div>
@endsection
