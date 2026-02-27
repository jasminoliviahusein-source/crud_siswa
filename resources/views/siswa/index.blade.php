<h2>Data Siswa</h2>

<a href="{{ route('siswa.create') }}">Tambah Data</a>

<table border="1" cellpadding="10">
    <tr>
        <th>Nama</th>
        <th>Umur</th>
        <th>Nilai</th>
        <th>Aksi</th>
    </tr>

    @foreach($data as $row)
    <tr>
        <td>{{ $row->nama }}</td>
        <td>{{ $row->umur }}</td>
        <td>{{ $row->nilai }}</td>
        <td>
            <a href="{{ route('siswa.edit', $row->id) }}">Edit</a>

            <form action="{{ route('siswa.destroy', $row->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit">Hapus</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>