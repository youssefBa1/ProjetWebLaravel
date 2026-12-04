@extends('layouts.app')
@section('title', 'Nouveau produit')
@section('content')
<div class="max-w-4xl space-y-5"><div><p class="cp-eyebrow">Administration</p><h1 class="mt-2 text-4xl font-black text-white">Nouveau produit</h1></div>
<form method="GET" action="{{ route('admin.products.create') }}" class="cp-panel flex flex-col gap-3 p-6 sm:flex-row sm:items-end">
<label class="block flex-1 text-sm text-[#c1bdb5]">Rechercher un média<input name="media_search" value="{{ $mediaSearch }}" placeholder="Titre, artiste ou réalisateur" class="cp-input mt-1 w-full"></label>
<label class="block text-sm text-[#c1bdb5]">Type<select name="media_type" class="cp-input mt-1"><option value="all" @selected($mediaSearchType === 'all')>Tous</option><option value="movie" @selected($mediaSearchType === 'movie')>Films</option><option value="tv_show" @selected($mediaSearchType === 'tv_show')>Séries</option><option value="album" @selected($mediaSearchType === 'album')>Albums</option></select></label>
<button class="cp-button">Rechercher</button></form>
@include('admin.products.external-results')
<form id="product-create-form" method="POST" action="{{ route('admin.products.store') }}" class="cp-panel space-y-4 p-6">
@csrf
@include('admin.products.form', ['product' => null])
<button class="cp-button">Créer</button></form></div>
@endsection
