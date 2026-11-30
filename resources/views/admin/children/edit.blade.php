<x-layouts.admin title="Edit {{ $child->displayName() }}">
    <div class="max-w-4xl mx-auto">
        <div class="mb-5 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-extrabold text-[#3B3540]">Edit Data {{ $child->displayName() }}</h1>
                <p class="text-sm text-gray-500">Perbarui profil anak, orang tua, atau caregiver.</p>
            </div>
            <a href="{{ route('admin.children.show', $child) }}" class="text-sm font-bold text-peach-600 hover:underline">← Kembali ke Profil</a>
        </div>

        <form method="POST" action="{{ route('admin.children.update', $child) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('admin.children._form', ['child' => $child, 'caregivers' => $caregivers])
        </form>
    </div>
</x-layouts.admin>

