<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Progress - {{ $data->judul }}</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

</head>

<body>

    <div class="container" style="max-width:500px;">

        <h2>Update Progress ✍️</h2>

        <form method="POST" action="/watchlist/update/{{ $data->id }}">

            @csrf

            <div class="form-group">
                <label>Judul Anime</label>

                <input
                    type="text"
                    name="judul"
                    value="{{ $data->judul }}"
                    required>

            </div>


            <div class="form-row">

                <div class="form-group">

                    <label>Ep. Nonton</label>

                    <input
                        type="number"
                        name="episode_nonton"
                        id="ep_nonton"
                        value="{{ $data->episode_nonton }}"
                        min="0"
                        oninput="validasiEpisode()">

                </div>


                <div class="form-group">

                    <label>Total Ep.</label>

                    <input
                        type="number"
                        name="episode_total"
                        id="total_ep"
                        value="{{ $data->episode_total }}"
                        min="1"
                        required
                        oninput="validasiEpisode()">

                </div>

            </div>


            <div class="form-group">

                <label>Status Menonton</label>

                <select name="status" id="status_select">

                    <option value="Watching" {{ $data->status=='Watching'?'selected':'' }}>
                        Watching
                    </option>

                    <option value="Completed" {{ $data->status=='Completed'?'selected':'' }}>
                        Completed
                    </option>

                    <option value="Plan to Watch" {{ $data->status=='Plan to Watch'?'selected':'' }}>
                        Plan to Watch
                    </option>

                    <option value="Dropped" {{ $data->status=='Dropped'?'selected':'' }}>
                        Dropped
                    </option>

                </select>

            </div>


            <div class="form-group">

                <label>Rating</label>

                <select name="rating">

                    <option value="0">Pilih Skor</option>

                    @for($i=10;$i>=1;$i--)

                    <option value="{{ $i }}" {{ $data->rating==$i?'selected':'' }}>
                        ⭐ {{ $i }} / 10
                    </option>

                    @endfor

                </select>

            </div>


            <button type="submit" class="btn-submit">

                Simpan Perubahan

            </button>


            <a href="/watchlist" class="btn-batal-form">

                Batal

            </a>

        </form>

    </div>


    <script>
        function validasiEpisode() {

            const nonton = document.getElementById('ep_nonton');
            const total = document.getElementById('total_ep');
            const status = document.getElementById('status_select');

            if (parseInt(nonton.value) > parseInt(total.value)) {
                nonton.value = total.value;
            }

            if (nonton.value != "" && total.value != "" && parseInt(nonton.value) === parseInt(total.value)) {
                status.value = "Completed";
            }

        }
    </script>


</body>

</html>