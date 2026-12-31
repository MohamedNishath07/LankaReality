@foreach(config("site_content.$editor") as $group => $fields)
    <section class="bg-white rounded-2xl shadow-sm border border-[#EEF2F6] p-6">
        <h2 class="font-semibold text-[#142B45] mb-4">{{ ucwords(str_replace('_', ' ', $group)) }}</h2>
        @if(in_array($group, ['navigation', 'quick_links']))
            <p class="mb-4 text-sm text-gray-600">Clear a label to hide a link. Use a path such as /properties or a full website URL.</p>
        @endif
        <div class="grid gap-4 {{ $editor === 'website' ? 'md:grid-cols-2' : '' }}">
            @include('admin.settings.fields')
        </div>
    </section>
@endforeach
