@extends('layouts.app')
@section('title',$announcement->title)
@section('content')
<article class="mx-auto max-w-xl rounded-2xl border bg-white p-6">
    @if($announcement->label)<span class="rounded-md bg-amber-100 px-2 py-1 text-xs font-bold text-amber-700">{{ $announcement->label }}</span>@endif
    <h1 class="mt-3 text-2xl font-bold">{{ $announcement->title }}</h1>
    <p class="mt-3 text-sm text-slate-600">{{ $announcement->description }}</p>
</article>
@endsection
