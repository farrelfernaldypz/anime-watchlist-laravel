<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>My Anime Watchlist</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body>
    <div class="container">
        <header>
            <h2>My Anime Watchlist ⛩️</h2>
        </header>
        <div class="action-bar">
            <a href="/watchlist/tambah" class="btn-tambah">
                <i class="fas fa-plus-circle"></i> Tambah Anime Baru
            </a>
        </div>
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Judul Anime</th>
                        <th>Progress</th>
                        <th>Status</th>
                        <th>Rating</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($watchlist as $row)
                    <tr>
                        <td><strong>{{ $row->judul }}</strong></td>
                        <td>
                            <div style="font-size:0.8rem;margin-bottom:4px">
                                Ep {{ $row->episode_nonton }} / {{ $row->episode_total }}
                            </div>
                            @php
                            $percent = $row->episode_total > 0 ? ($row->episode_nonton / $row->episode_total) * 100 : 0;
                            $barColor = $percent == 100 ? '#2ecc71' : '#9CD5FF';
                            @endphp
                            <div style="width:100%;background:#eee;height:6px;border-radius:10px">
                                <div style="width:{{ $percent }}%;background:{{ $barColor }};height:100%;border-radius:10px"></div>
                            </div>
                        </td>
                        <td>
                            <span class="status-badge {{ strtolower(str_replace(' ','-',$row->status)) }}">
                                {{ $row->status }}
                            </span>
                        </td>
                        <td>
                            <i class="fas fa-star" style="color:#f1c40f"></i>
                            {{ $row->rating }}/10
                        </td>
                        <td>
                            <a href="/watchlist/edit/{{ $row->id }}" class="btn-edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="/watchlist/hapus/{{ $row->id }}" class="btn-hapus delete-btn">
                                <i class="fas fa-trash-alt"></i>
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>

<script>
    const deleteButtons = document.querySelectorAll('.delete-btn');

    deleteButtons.forEach(button => {

        button.addEventListener('click', function(e) {

            e.preventDefault();

            const href = this.getAttribute('href');

            Swal.fire({
                title: 'Yakin mau hapus?',
                text: "Data yang dihapus tidak bisa dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#355872',
                cancelButtonColor: '#e74c3c',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal'
            }).then((result) => {

                if (result.isConfirmed) {
                    window.location.href = href;
                }

            });

        });

    });
</script>

</html>