<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Laporan Dashboard Dapur Manis</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #1f2937; }
        h1 { font-size: 20px; margin-bottom: 12px; }
        h2 { font-size: 16px; margin-top: 20px; margin-bottom: 8px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; font-size: 12px; }
        th, td { border: 1px solid #d1d5db; padding: 6px; text-align: left; }
        th { background: #f3f4f6; font-weight: bold; }
        .grid { display: flex; gap: 16px; flex-wrap: wrap; }
        .card { border: 1px solid #d1d5db; border-radius: 8px; padding: 12px; flex: 1 1 45%; }
    </style>
</head>
<body>
    <h1>Laporan Dashboard Dapur Manis</h1>
    <p>Generated at: {{ now()->format('d M Y H:i') }}</p>

    <div class="grid">
        <div class="card">
            <h2>Pengguna</h2>
            <p>Total: {{ $usersTotal }}</p>
            <p>Pengguna Baru (7 hari): {{ $newUsers }}</p>
            <p>Retensi (7 hari): {{ number_format($retentionRate, 1) }}%</p>
            <ul>
                @foreach ($usersByRole as $role => $count)
                    <li>{{ ucfirst($role) }}: {{ $count }}</li>
                @endforeach
            </ul>
        </div>
        <div class="card">
            <h2>Resep</h2>
            <p>Total: {{ $recipesTotal }}</p>
            <p>Dipublikasikan: {{ $recipesPublished }}</p>
            <p>Draft: {{ $recipesDraft }}</p>
            <p>Total Tayangan: {{ $totalViews }}</p>
            <p>Rating Rata-rata: {{ number_format($avgRating ?? 0, 2) }}</p>
        </div>
    </div>

    <h2>Pertumbuhan 8 Minggu</h2>
    <table>
        <thead>
            <tr>
                <th>Minggu</th>
                <th>User Baru</th>
                <th>Resep Baru</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($growthLabels as $idx => $label)
                <tr>
                    <td>{{ $label }}</td>
                    <td>{{ $userGrowthData[$idx] ?? 0 }}</td>
                    <td>{{ $recipeGrowthData[$idx] ?? 0 }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h2>Distribusi Negara</h2>
    <div class="grid">
        <div class="card">
            <h3>Semua Negara</h3>
            <ul>
                @foreach ($userCountries as $country)
                    <li>{{ $country->code }}: {{ $country->total }}</li>
                @endforeach
            </ul>
        </div>
        <div class="card">
            <h3>Top 10 Negara</h3>
            <ul>
                @foreach ($topCountries as $country)
                    <li>{{ $country->code }}: {{ $country->total }}</li>
                @endforeach
            </ul>
        </div>
    </div>

    <h2>Top Resep</h2>
    <table>
        <thead>
            <tr>
                <th>Judul</th>
                <th>Views</th>
                <th>Rating</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($topRecipes as $recipe)
                <tr>
                    <td>{{ $recipe->title }}</td>
                    <td>{{ $recipe->view_count }}</td>
                    <td>{{ number_format($recipe->average_rating, 1) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h2>Status Moderasi</h2>
    <div class="grid">
        <div class="card">
            <h3>Galeri</h3>
            <ul>
                @foreach ($galleryCounts as $status => $count)
                    <li>{{ ucfirst($status) }}: {{ $count }}</li>
                @endforeach
            </ul>
        </div>
        <div class="card">
            <h3>Review</h3>
            <ul>
                @foreach ($reviewCounts as $status => $count)
                    <li>{{ ucfirst($status) }}: {{ $count }}</li>
                @endforeach
            </ul>
        </div>
    </div>

    <h2>Galeri Pending > 2 Hari</h2>
    <table>
        <thead>
            <tr>
                <th>Judul</th>
                <th>Author</th>
                <th>Dibuat</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($latePendingGalleries as $gallery)
                <tr>
                    <td>{{ $gallery->title }}</td>
                    <td>{{ $gallery->author->name }}</td>
                    <td>{{ $gallery->created_at->format('d M Y H:i') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h2>Review Pending > 2 Hari</h2>
    <table>
        <thead>
            <tr>
                <th>Author</th>
                <th>Rating</th>
                <th>Dibuat</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($latePendingReviews as $review)
                <tr>
                    <td>{{ $review->author->name }}</td>
                    <td>{{ $review->rating }}</td>
                    <td>{{ $review->created_at->format('d M Y H:i') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
