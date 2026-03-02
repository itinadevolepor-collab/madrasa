@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Admin Dashboard</h4>
                    <form action="{{ route('admin.logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-danger">Logout</button>
                    </form>
                </div>
                <div class="card-body">
                    <p class="lead">Welcome, <strong>{{ Auth::user()->name }}</strong>!</p>
                    
                    <hr>
                    
                    <h5 class="mb-4">Management Panel</h5>
                    <div class="row">
                        <!-- Add Student Box -->
                        <div class="col-md-4">
                            <div class="card text-center p-4" style="cursor: pointer; border: 2px solid #007bff; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;" 
                                 onclick="document.getElementById('addStudentModal').showModal()">
                                <div style="font-size: 3rem; margin-bottom: 1rem;">👨‍🎓</div>
                                <h5>Add Student</h5>
                                <p class="mb-0">Create new student account</p>
                            </div>
                        </div>

                        <!-- Add Staff Box -->
                        <div class="col-md-4">
                            <div class="card text-center p-4" style="cursor: pointer; border: 2px solid #28a745; background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); color: white;">
                                <div style="font-size: 3rem; margin-bottom: 1rem;">👨‍💼</div>
                                <h5>Add Staff</h5>
                                <p class="mb-0">Create new staff account</p>
                            </div>
                        </div>

                        <!-- Add Subject Box -->
                        <div class="col-md-4">
                            <div class="card text-center p-4" style="cursor: pointer; border: 2px solid #ffc107; background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); color: white;"
                                 onclick="document.getElementById('addSubjectModal').showModal()">
                                <div style="font-size: 3rem; margin-bottom: 1rem;">📚</div>
                                <h5>Add Subject</h5>
                                <p class="mb-0">Create new subject</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Student Modal -->
<dialog id="addStudentModal" style="width: 500px; padding: 0; border: none; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
    <div style="padding: 2rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h5 style="margin: 0;">Add New Student</h5>
            <button onclick="document.getElementById('addStudentModal').close()" style="background: none; border: none; font-size: 1.5rem; cursor: pointer;">&times;</button>
        </div>

        <form action="{{ route('admin.students.store') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label for="name" class="form-label">Full Name <span style="color: red;">*</span></label>
                <input type="text" class="form-control" id="name" name="name" required>
            </div>

            <div class="mb-3">
                <label for="roll_no" class="form-label">Roll Number <span style="color: red;">*</span></label>
                <input type="text" class="form-control" id="roll_no" name="roll_no" required>
            </div>

            <div class="mb-3">
                <label for="class" class="form-label">Class <span style="color: red;">*</span></label>
                <input type="text" class="form-control" id="class" name="class" placeholder="e.g., 10-A" required>
            </div>

            <div class="mb-3">
                <label for="username" class="form-label">User ID <span style="color: red;">*</span></label>
                <input type="text" class="form-control" id="username" name="username" required>
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Password <span style="color: red;">*</span></label>
                <input type="password" class="form-control" id="password" name="password" required>
            </div>

            <div class="mb-3">
                <small class="text-muted">
                    After creating the account the student may login at
                    <a href="{{ route('student.login') }}" target="_blank">student login</a>
                    using the User ID and password provided above.
                </small>
            </div>
            <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                <button type="button" onclick="document.getElementById('addStudentModal').close()" class="btn btn-secondary">Cancel</button>
                <button type="submit" class="btn btn-primary">Add Student</button>
            </div>
        </form>
    </div>
</dialog>

<!-- Add Subject Modal -->
<dialog id="addSubjectModal" style="width: 500px; padding: 0; border: none; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
    <div style="padding: 2rem;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1.5rem;">
            <h5 style="margin: 0;">Add New Subject</h5>
            <button onclick="document.getElementById('addSubjectModal').close()" style="background: none; border: none; font-size: 1.5rem; cursor: pointer;">&times;</button>
        </div>

        <form action="{{ route('admin.subjects.store') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label for="subject_name" class="form-label">Subject Name <span style="color: red;">*</span></label>
                <input type="text" class="form-control" id="subject_name" name="subject_name" placeholder="e.g., Mathematics" required>
            </div>

            <div class="mb-3">
                <label for="subject_class" class="form-label">Class <span style="color: red;">*</span></label>
                <input type="text" class="form-control" id="subject_class" name="class" placeholder="e.g., 10-A" required>
            </div>

            <div style="display: flex; gap: 1rem; justify-content: flex-end;">
                <button type="button" onclick="document.getElementById('addSubjectModal').close()" class="btn btn-secondary">Cancel</button>
                <button type="submit" class="btn btn-primary">Add Subject</button>
            </div>
        </form>
    </div>
</dialog>

<style>
dialog::backdrop {
    background-color: rgba(0, 0, 0, 0.5);
}
</style>
@endsection
