<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create New Template</title>
    <!-- Bootstrap 5 CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container-fluid mt-5 mb-5 px-4">
        <div class="row justify-content-center">
            <div class="col-lg-11">
                <div class="card shadow-lg border-0">
                    
                    <div class="card-header bg-secondary text-white py-5">
                        <h4 class="mb-0 fw-bold">Create New Template</h4>
                    </div>
                    
                    
                    @if ($errors->any())
                        <div class="alert alert-danger mt-3 text-decoration-none">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="card-body py-5 px-5">
                        
                        <form action="{{ route('templates.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="row">
                                <div class="col-md-6 mb-5">
                                    <label for="name" class="form-label fw-semibold">Template Name</label>
                                    <input type="text" name="name" class="form-control fw-semibold" id="name" placeholder="e.g., Winter Course Template" required>
                                </div>

                                <div class="col-md-6 mb-5">
                                    <label for="certificate_title" class="form-label fw-semibold">Title of Certificate</label>
                                    <input type="text" name="certificate_title" class="form-control fw-semibold" id="certificate_title" placeholder="e.g., Certificate of Achievement" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-5">
                                    <label for="organization_name" class="form-label fw-semibold">Organization Name</label>
                                    <input type="text" name="organization_name" class="form-control fw-semibold" id="organization_name" placeholder="e.g., Tech Academy" required>
                                </div>

                                <div class="col-md-6 mb-5">
                                    <label for="certificate_date" class="form-label fw-semibold">Certificate Date</label>
                                    <input type="date" name="certificate_date" class="form-control fw-semibold" id="certificate_date" required>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-5">
                                    <label for="logo_path" class="form-label fw-semibold">Upload Logo</label>
                                    <input type="file" name="logo_path" class="form-control fw-semibold" id="logo_path" accept="image/*">
                                </div>

                                <div class="col-md-6 mb-5">
                                    <label for="gender" class="form-label fw-semibold">Target Gender</label>
                                    <select name="gender" class="form-select fw-semibold" id="gender">
                                        <option value="both">Both (Mr. / Madam)</option>
                                        <option value="male">Male Only (Mr.)</option>
                                        <option value="female">Female Only (Madam)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="mb-5">
                                <label for="description" class="form-label fw-semibold">Description</label>
                                <textarea name="description" class="form-control fw-semibold" id="description" rows="8" placeholder="Main text for the certificate..."></textarea>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                                <button type="submit" class="btn btn-danger px-4 fw-bold">Save Template</button>
                            </div>

                        </form>
                    </div>
                    
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS CDN -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>