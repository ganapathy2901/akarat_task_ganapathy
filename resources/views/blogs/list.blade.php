<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="{{ asset('css/list.css') }}">
    <title>User Blog List</title>
</head>
<body>
     <header>
        <h1>User Blogs List</h1>
        <div style="text-align: right; margin-top: 10px;">
            <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="back-btn">Logout</button>
                </form>
        </div>
    </header>
    <table>
        <thead>
            <tr>
                <th>S.No</th>
                <th>Title</th>
                <th>Description</th>
                <th>Status</th>
                <th>Image</th>
                <th>Delete</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($items as $blog)
                <tr>
                    <td>{{ $blog->id }}</td>
                    @if($blog->is_published)
                        <td>{{ $blog->title }}</a></td>
                    @else
                        <td><a href="{{ url('blogs/edit/' . $blog->id) }}" class="btn-link">{{ $blog->title }}</a></td>
                    @endif
                    <td>{{ $blog->description }}</td>
                    <td>
                        @if($blog->is_published)
                            <span style="color: green;">Published</span>
                        @elseif($blog->is_pending)
                            <span style="color: orange;">Pending</span>
                        @elseif($blog->is_rejected)
                            <span style="color: red;">Rejected</span>
                        @else
                            <span>Unknown</span>
                        @endif
                    </td>
                    <td>
                        @if($blog->image)
                            <img src="{{ asset('storage/' . $blog->image) }}" alt="Blog Image" style="width: 100px; height: auto;">
                        @else
                            <span>No Image</span>
                        @endif
                    </td>
                    <td>
                        <form action="{{ url('blogs/delete/' . $blog->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this blog?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="del">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="no-data">No blogs found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="pagination">
        {{ $items->links('pagination::bootstrap-4') }}
    </div>
</body>
</html>
