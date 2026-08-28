<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-secondary text-white py-5">
                        <h4 class="mb-0 fw-bold">Add New Student (Admin Dashboard)</h4>
                    </div>
                    <div class="card-body p-5">
                        
                        @if (session('success'))
                            <div class="alert alert-success">{{ session('success') }}</div>
                        @endif

                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('students.store') }}" method="POST">
                            @csrf 

                            <div class="mb-4">
                                <label class="form-label  fs-3 fw-semibold">Student Full Name:</label>
                                <input type="text" name="name" id="studentName" class="form-control" placeholder="e.g., Ahmed Ali" required>
                            </div>
                            @error('name')
                               <p class = "text-danger">{{$message}}</p>
                            @enderror

                            <div class="mb-4">
                                <label class="form-label fw-semibold fs-3">Gender:</label>
                                <select name="gender" class="form-select p-3" required>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                </select>
                            </div>

                            <div class="mb-4">
                                <label class="form-label fs-3 fw-semibold">Course Name:</label>
                                <input type="text" name="course_name" class="form-control p-3" placeholder="e.g., Computer Science" required>
                            </div>

                            <div class="d-grid">
                                <button type="submit" class="btn btn-primary py-3 fw-bold">Save</button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

</body>
</html>