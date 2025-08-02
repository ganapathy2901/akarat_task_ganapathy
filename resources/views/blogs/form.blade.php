<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>{{ isset($blogs) ? 'Edit' : 'Register' }} Blogs</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script>
        function getSelectedStatus() {
            const selected = document.querySelector('input[name="status"]:checked');
            if (selected) {
                alert("Selected status: " + selected.value);
                console.log(selected.value);
            } else {
                alert("No status selected");
            }
        }
    </script>
</head>
<body>
@php
    $status = old('status');
    if (!$status && isset($blogs)) {
        if ($blogs->is_pending) $status = 'pending';
        elseif ($blogs->is_published) $status = 'published';
        elseif ($blogs->is_rejected) $status = 'rejected';
    }
@endphp
<div class="container">
    <h2>{{ isset($blogs) ? 'Edit' : 'Register' }} Blogs</h2>

    <form method="POST" enctype="multipart/form-data"
          action="{{ isset($blogs) ? url('blogs/update/' . $blogs->id) : url('blogs/store') }}">
        @csrf
        @if(isset($blogs)) @method('PUT') @endif

        <div class="form-group">
            <label>Title</label>
            <input type="text" name="title" value="{{ old('title', $blogs->title ?? '') }}" readonly>
        </div>

        <div class="form-group">
            <label>Description</label>
            <textarea class="textara" name="description" readonly>{{ old('description', $blogs->description ?? '') }}</textarea>
        </div>

        <div class="form-group">
            <label>Status</label><br>
            <label>
                <input type="radio" name="status" value="pending"
                    @checked($status == 'pending')>
                Pending
            </label><br>
            <label>
                <input type="radio" name="status" value="published"
                    @checked($status == 'published')>
                Published
            </label><br>
            <label>
                <input type="radio" name="status" value="rejected"
                    @checked($status == 'rejected')>
                Rejected
            </label>
        </div>

        <div class="form-group">
            <label>Image <span class="txtclr">(jpg, jpeg, png only — max 1MB)</span></label>
            <input type="file" name="image" accept=".jpg,.jpeg,.png" disabled>
            @if(isset($blogs) && $blogs->image)
                <div style="margin-top:10px;">
                    <strong>Current Image:</strong><br>
                    <img src="{{ asset('uploads/blogs/' . $blogs->image) }}" alt="Current Blog Image" width="150">
                </div>
            @endif
        </div>

        <button type="submit" onclick="getSelectedStatus()">
            {{ isset($blogs) ? 'Update' : 'Register' }}
        </button>
    </form>

    <a class="back-link" href="{{ route('blogs.index') }}">← Back to Blogs List</a>
</div>

</body>
</html>
