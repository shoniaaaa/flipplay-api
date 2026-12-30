
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlipPlay - Daftar Media</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 35px;
            font-family: Arial, sans-serif;
            background: #f4f5f9;
            color: #25243a;
        }

        .container {
            max-width: 1100px;
            margin: auto;
        }

        h1 {
            color: #5535a5;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #777;
            margin-bottom: 25px;
        }

        .table-wrapper {
            background: white;
            padding: 20px;
            border-radius: 12px;
            overflow-x: auto;
            box-shadow: 0 3px 15px rgba(0,0,0,0.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 13px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        th {
            background: #f5f1ff;
            color: #5535a5;
        }

        img {
            width: 65px;
            height: 85px;
            object-fit: cover;
            border-radius: 6px;
        }

        .empty {
            text-align: center;
            padding: 30px;
            color: #888;
        }
    </style>
</head>

<body>
<div class="container">

    <h1>FlipPlay</h1>
    <p class="subtitle">Daftar Anime, Manga, Drama, dan Novel</p>

    <div class="table-wrapper">
        <h3>Daftar Media</h3>

        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Cover</th>
                    <th>Judul</th>
                    <th>Tipe</th>
                    <th>Genre</th>
                    <th>Tahun</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($media as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>
                            @if ($item->cover_url)
                                @php
                                    $cover = str_starts_with($item->cover_url, 'http://')
                                        || str_starts_with($item->cover_url, 'https://')
                                        ? $item->cover_url
                                        : asset('storage/' . $item->cover_url);
                                @endphp

                                <img src="{{ $cover }}" alt="{{ $item->title }}">
                            @else
                                Tidak ada cover
                            @endif
                        </td>

                        <td>{{ $item->title }}</td>
                        <td>{{ $item->type }}</td>
                        <td>{{ $item->genre ?? '-' }}</td>
                        <td>{{ $item->release_year ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="empty">
                            Belum ada data media.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <p>Total media: {{ $media->count() }}</p>
    </div>

</div>
</body>
</html>
