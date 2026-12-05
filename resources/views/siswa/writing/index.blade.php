@extends('layouts.app')
@section('title','Latihan Menulis')
@section('content')
<div class="grid gap-6 lg:grid-cols-3"><div class="lg:col-span-2"><h1 class="mb-4 text-2xl font-bold">Latihan Menulis</h1><form id="writing-form" method="POST" action="{{ $draft ? route('writing.update', $draft) : route('writing.store') }}" class="rounded-2xl border bg-white p-5">@csrf @if($draft) @method('PATCH') @endif<input id="writing-title" name="title" value="{{ ($draft ? $draft->title : '') }}" required placeholder="Judul tulisan" class="mb-3 w-full rounded-xl border px-4 py-2.5 text-sm"><textarea id="writing-content" name="content" maxlength="50000" placeholder="Tulis minimal 250 kata..." class="h-96 w-full rounded-xl border px-4 py-3 text-sm">{{ ($draft ? $draft->content : '') }}</textarea><div class="mt-3 flex items-center justify-between"><div><span id="word-count" class="text-xs text-slate-500">0 / 250 kata</span><span id="save-status" class="ml-3 text-xs text-slate-400"></span></div><button class="rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white">Simpan Draft</button></div></form></div><aside><h2 class="mb-4 font-bold">Draft Tersimpan</h2><div class="space-y-3">@forelse($drafts as $savedDraft)<a href="{{ route('writing.edit', $savedDraft) }}" class="block rounded-2xl border bg-white p-4"><p class="font-semibold">{{ $savedDraft->title }}</p><p class="mt-1 text-xs text-slate-500">{{ $savedDraft->word_count }} kata</p></a>@empty<p class="text-sm text-slate-500">Belum ada draft.</p>@endforelse</div></aside></div>
@push('scripts')<script>
const writingForm=document.getElementById('writing-form');
const writingTitle=document.getElementById('writing-title');
const writingContent=document.getElementById('writing-content');
const wordCount=document.getElementById('word-count');
const saveStatus=document.getElementById('save-status');
let saveTimer;
const updateWordCount=()=>{const count=(writingContent.value.match(/[A-Za-z0-9_]+/g)||[]).length;wordCount.textContent=count+' / 250 kata';};
const saveDraft=async(manualSave=false)=>{if(!writingTitle.value.trim()){saveStatus.textContent='Isi judul untuk menyimpan otomatis.';return;}saveStatus.textContent='Menyimpan...';const formData=new FormData(writingForm);if(manualSave){formData.append('manual_save','1');}try{const response=await fetch(writingForm.action,{method:'POST',headers:{'X-CSRF-TOKEN':formData.get('_token'),'Accept':'application/json'},body:formData});if(!response.ok){throw new Error('Draft gagal disimpan. Periksa isian dan coba lagi.');}saveStatus.textContent='Tersimpan';}catch(error){saveStatus.textContent=error.message;}};
const scheduleSave=()=>{clearTimeout(saveTimer);saveStatus.textContent='Perubahan belum tersimpan';saveTimer=setTimeout(saveDraft,900);};
writingContent.addEventListener('input',()=>{updateWordCount();scheduleSave();});
writingTitle.addEventListener('input',scheduleSave);
writingForm.addEventListener('submit',async event=>{event.preventDefault();clearTimeout(saveTimer);await saveDraft(true);});
updateWordCount();
</script>@endpush
@endsection
