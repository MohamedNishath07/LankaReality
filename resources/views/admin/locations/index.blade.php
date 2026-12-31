@extends('admin.layout')

@section('title', 'Location Management')

@section('content')
<div class="max-w-5xl">
    <h1 class="text-2xl font-bold text-[#142B45] mb-6">Location Management</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 2xl:grid-cols-3 gap-4 mb-6">
        <form method="POST" action="{{ route('admin.locations.provinces.store') }}" class="bg-white rounded-2xl shadow-sm border border-[#EEF2F6] p-4 flex flex-col gap-3">
            @csrf
            <input type="text" name="name" aria-label="Province name" placeholder="New province" required class="flex-1 px-3 py-2 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none text-sm">
            <button type="submit" class="bg-[#142B45] text-white px-4 py-2 rounded-xl text-sm font-semibold hover:bg-[#0e2034] transition">Add</button>
        </form>

        <form method="POST" action="{{ route('admin.locations.districts.store') }}" class="bg-white rounded-2xl shadow-sm border border-[#EEF2F6] p-4 flex flex-col gap-3">
            @csrf
            <select name="province_id" aria-label="Province" required class="px-3 py-2 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl text-sm">
                <option value="">Province</option>
                @foreach($provinces as $p)
                    <option value="{{ $p->id }}">{{ $p->name }}</option>
                @endforeach
            </select>
            <input type="text" name="name" aria-label="District name" placeholder="New district" required class="flex-1 px-3 py-2 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none text-sm">
            <button type="submit" class="bg-[#142B45] text-white px-4 py-2 rounded-xl text-sm font-semibold hover:bg-[#0e2034] transition">Add</button>
        </form>

        <form method="POST" action="{{ route('admin.locations.cities.store') }}" class="bg-white rounded-2xl shadow-sm border border-[#EEF2F6] p-4 flex flex-col gap-3">
            @csrf
            <select name="district_id" aria-label="District" required class="px-3 py-2 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl text-sm">
                <option value="">District</option>
                @foreach($provinces as $p)
                    @foreach($p->districts as $d)
                        <option value="{{ $d->id }}">{{ $d->name }}</option>
                    @endforeach
                @endforeach
            </select>
            <input type="text" name="name" aria-label="City or town name" placeholder="New city/town" required class="flex-1 px-3 py-2 bg-[#F8FAFC] border border-[#EEF2F6] rounded-xl focus:ring-2 focus:ring-[#159B78] outline-none text-sm">
            <button type="submit" class="bg-[#142B45] text-white px-4 py-2 rounded-xl text-sm font-semibold hover:bg-[#0e2034] transition">Add</button>
        </form>
    </div>

    <div class="space-y-4">
        @foreach($provinces as $province)
            <div class="bg-white rounded-2xl shadow-sm border border-[#EEF2F6] p-4">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="font-semibold text-[#142B45]">{{ $province->name }}</h3>
                    <form method="POST" action="{{ route('admin.locations.provinces.destroy', $province) }}" class="inline" onsubmit="return confirm('Delete province and all districts?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="text-red-500 text-xs hover:underline">Delete</button>
                    </form>
                </div>
                @foreach($province->districts as $district)
                    <div class="ml-4 mb-3">
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-[#182230]">{{ $district->name }}</span>
                            <form method="POST" action="{{ route('admin.locations.districts.destroy', $district) }}" class="inline" onsubmit="return confirm('Delete district?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-red-500 text-xs hover:underline">Delete</button>
                            </form>
                        </div>
                        @if($district->cities->count())
                            <div class="ml-4 mt-1 flex flex-wrap gap-1">
                                @foreach($district->cities as $city)
                                    <span class="bg-[#EEF2F6] text-[#182230]/70 px-2 py-0.5 rounded-full text-xs flex items-center gap-1">
                                        {{ $city->name }}
                                        <form method="POST" action="{{ route('admin.locations.cities.destroy', $city) }}" class="inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-red-400 hover:text-red-600" aria-label="Delete {{ $city->name }}">&times;</button>
                                        </form>
                                    </span>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        @endforeach
    </div>
</div>
@endsection