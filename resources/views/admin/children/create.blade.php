<x-layouts.admin title="Tambah Anak">
    <div class="max-w-4xl mx-auto">
        <div class="mb-5 flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-extrabold text-[#3B3540]">Tambah Anak Baru</h1>
                <p class="text-sm text-gray-500">Isi data anak, alergi, orang tua, dan penjemput yang diizinkan.</p>
            </div>
            <a href="{{ route('admin.children.index') }}" class="text-sm font-bold text-peach-600 hover:underline">← Kembali</a>
        </div>

        <form method="POST" action="{{ route('admin.children.store') }}" enctype="multipart/form-data">
            @csrf
            @include('admin.children._form', ['caregivers' => $caregivers])
        </form>
    </div>
</x-layouts.admin>

