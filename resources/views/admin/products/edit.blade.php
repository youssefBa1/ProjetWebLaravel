@extends('layouts.app')
@section('title', 'Modifier le produit')
@section('content')
<div class="max-w-xl space-y-5"><div><p class="cp-eyebrow">Administration</p><h1 class="mt-2 text-4xl font-black text-white">Modifier le produit</h1></div><form method="POST" action="{{ route('admin.products.update', $product) }}" class="cp-panel space-y-4 p-6">
@csrf
@method('PUT')
@include('admin.products.form')
<button class="cp-button">Enregistrer</button></form></div>
@endsection
