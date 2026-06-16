<table class="table table-hover align-middle mb-0">
    <thead class="table-dark text-center">
        <tr>
            <th scope="col" style="width: 12%;">Id Buku</th>
            <th scope="col">Judul Buku</th>
            <th scope="col">Nama Pengarang</th>
            <th scope="col" style="width: 15%;">Kategori</th>
            <th scope="col" style="width: 8%;">Stok</th>
            <th scope="col" style="width: 15%;">Cover</th>
            @if (Auth::user()->status == "admin")
                <th scope="col" style="width: 18%;">Aksi</th>
            @endif
        </tr>
    </thead>

    <tbody>
        @foreach($data as $buku)
        <tr>
            <td class="text-center fw-bold text-secondary">{{ $buku->idBuku }}</td>
            <td class="fw-semibold text-dark">{{ $buku->NamaBuku }}</td>
            <td>{{ $buku->NamaPengarang }}</td>
            <td class="text-center">
                <span class="badge bg-light text-dark border px-2 py-1.5">{{ $buku->Kategori }}</span>
            </td>
            <td class="text-center fw-bold">{{ $buku->qty }}</td>
            <td class="text-center">
                @if($buku->Cover)
                    <img src="{{ asset('storage/' . $buku->Cover) }}" alt="{{ $buku->NamaBuku }}"
                         class="rounded shadow-sm border"
                         style="max-width: 65px; max-height: 90px; object-fit: cover;">
                @else
                    <span class="text-muted small italic">No Cover</span>
                @endif
            </td>
            @if (Auth::user()->status == "admin")
                <td class="text-center">
                    <div class="d-flex gap-2 justify-content-center">
                        <a href="edit/{{ $buku->idBuku }}" class="btn btn-warning btn-sm fw-semibold text-dark px-3">
                            <i class="fa-solid fa-pen-to-square me-1"></i> Edit
                        </a>

                        <form action="deleteBuku/{{ $buku->idBuku }}" method="POST" class="m-0"
                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus buku ini?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm fw-semibold px-3">
                                <i class="fa-solid fa-trash-can me-1"></i> Hapus
                            </button>
                        </form>
                    </div>
                </td>
            @endif
        </tr>
        @endforeach
    </tbody>
</table>
