<x-layouts.app title="Edit Obat">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-2xl font-bold text-slate-800">Edit Obat</h2>
        <a href="{{ route('obat.index') }}" class="btn bg-slate-500 text-white">Kembali</a>
    </div>

    <div class="card bg-base-100 shadow-md rounded-2 border p-6">
        <form action="{{ route('obat.update', $obat->id) }}" method="POST">
            @csrf @method('PUT')
            <div class="space-y-4">
                <div>
                    <label class="label font-semibold">Nama Obat</label>
                    <input type="text" name="nama_obat" value="{{ old('nama_obat', $obat->nama_obat) }}" class="input input-bordered w-full" />
                    @error('nama_obat') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="label font-semibold">Kemasan</label>
                    <input type="text" name="kemasan" value="{{ old('kemasan', $obat->kemasan) }}" class="input input-bordered w-full" />
                    @error('kemasan') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="label font-semibold">Harga</label>
                    <input type="number" name="harga" value="{{ old('harga', $obat->harga) }}" min="0" class="input input-bordered w-full" required />
                    @error('harga') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="label font-semibold">Stok</label>
                    <input type="number" name="stok" value="{{ old('stok', $obat->stok ?? 0) }}" min="0" class="input input-bordered w-full" required />
                    @error('stok') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
            </div>
            <button type="submit" class="btn bg-[#2d4499] text-white mt-6">Perbarui</button>
        </form>
    </div>
</x-layouts.app>