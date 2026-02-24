<!DOCTYPE html>
<html lang="en">
<head>
    <title>Laravel Features</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <main class="container my-5">
        
        <h1 class="mb-4">Laravel Features</h1>

        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>ID</th>
                        <th>Feature Name</th>
                        <th>Description</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($features as $feature)
                        <tr>
                            <td>{{ $feature->id }}</td>
                            <td class="fw-bold text-nowrap">{{ $feature->feature }}</td>
                            <td>{{ $feature->description }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <footer class="mt-5 text-muted border-top pt-3">
            <p>©2025 Web Development Technologies - Midterm Exam</p>
        </footer>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>