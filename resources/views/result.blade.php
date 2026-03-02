@extends('layouts.app')

@section('content')
<h1>Result</h1>

{{-- server side upload form (will parse data on the backend and store in session) --}}
<div class="mb-4">
    <p class="small text-muted mb-3">
        <strong>To upload results:</strong> <a href="{{ route('result.template') }}" class="link-primary">Download the sample template</a> → Open in Excel → Fill in student data → Save as CSV → Upload below
    </p>
<form action="{{ route('result.upload') }}" method="POST" enctype="multipart/form-data" class="mb-4">
    @csrf
    <div class="row g-2 align-items-end">
        <div class="col-auto">
            <label for="result_file" class="form-label">Choose file</label>
            <input type="file" class="form-control" name="result_file" id="result_file" accept=".xlsx,.xls,.csv" required>
        </div>
        <div class="col-auto">
            <button type="submit" class="btn btn-primary">Upload</button>
        </div>
    </div>
    @if($errors->has('result_file'))
        <div class="alert alert-danger small mt-2">{{ $errors->first('result_file') }}</div>
    @endif
</form>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

{{-- automatically generated table for data previously uploaded via server --}}
@if(!empty($results))
    <h5 class="mt-5 mb-3">Uploaded Results</h5>
    <div class="table-responsive">
        <table class="table table-hover table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Name</th>
                    <th>Class</th>
                    <th>Maximum Marks</th>
                    <th>Marks Scored</th>
                    <th>Percentage</th>
                </tr>
            </thead>
            <tbody>
            @foreach($results as $row)
                <tr>
                    <td><strong>{{ $row['Name'] ?? '' }}</strong></td>
                    <td>{{ $row['Class'] ?? '' }}</td>
                    <td class="text-center">{{ $row['Maximum Marks'] ?? $row['MaxMarks'] ?? '' }}</td>
                    <td class="text-center">{{ $row['Marks Scored'] ?? $row['Marks'] ?? '' }}</td>
                    <td class="text-center"><strong>{{ $row['Percentage'] !== '' ? $row['Percentage'].'%' : '' }}</strong></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@endif

@endsection
