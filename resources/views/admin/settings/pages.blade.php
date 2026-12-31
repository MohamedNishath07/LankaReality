@extends('admin.layout')
@section('title', 'Page Management')
@section('content')
    <form method="POST" action="{{ route('admin.pages.update') }}" enctype="multipart/form-data" class="max-w-4xl space-y-6">
        @csrf
        @method('PUT')
        <h1 class="text-2xl font-bold text-[#142B45]">Page Management</h1>
        <p>Use {site} to insert the website name. Edit phone, email and address in Website Settings.</p>
        <label class="ad-jump">Jump to section
            <select data-admin-jump><option value="">Choose a section</option></select>
        </label>
        @include('admin.settings.groups', ['editor' => 'pages'])
        <div class="ad-save">
            <button type="submit" class="bg-[#142B45] text-white rounded-xl px-6 py-3">Save Pages</button>
        </div>
    </form>
@endsection
