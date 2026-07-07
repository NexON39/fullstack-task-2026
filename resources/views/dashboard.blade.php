<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Dashboard</title>
<style>
body {
    font-family: Arial, sans-serif;
    margin: 40px;
}
table {
    border-collapse: collapse;
    width: 100%;
}
th, td {
    border: 1px solid #ccc;
    padding: 8px 12px;
    text-align: left;
}
th {
    background: #f5f5f5;
}
img {
    max-width: 80px;
    display: block;
}
</style>
</head>
<body>
<h1>Advertisements Dashboard</h1>
<table>
<thead>
<tr>
<th>ID</th>
<th>Image</th>
<th>Text</th>
<th>Impressions</th>
<th>Clicks</th>
<th>Created At</th>
</tr>
</thead>
<tbody>
@foreach ($advertisements as $advertisement)
<tr>
<td>{{ $advertisement->id }}</td>
<td><img src="{{ Storage::disk('public')->url($advertisement->image_path) }}" alt=""></td>
<td>{{ $advertisement->text }}</td>
<td>{{ $advertisement->impressions_count }}</td>
<td>{{ $advertisement->clicks_count }}</td>
<td>{{ $advertisement->created_at }}</td>
</tr>
@endforeach
</tbody>
</table>
</body>
</html>