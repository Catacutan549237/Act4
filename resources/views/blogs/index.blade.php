<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Blog List</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f4f4f4; }
        .container { max-width: 900px; margin: 0 auto; background-color: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { text-align: center; margin-bottom: 30px; }
        .success-message { background-color: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 20px; text-align: center; }
        .create-link { background-color: #007bff; color: white; padding: 10px 15px; border-radius: 5px; text-decoration: none; margin-bottom: 20px; display: inline-block; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 12px; text-align: left; }
        th { background-color: #f2f2f2; }
        td img { max-width: 100px; height: auto; border-radius: 4px; }
        .edit-button, .delete-button { padding: 8px 12px; border: none; border-radius: 4px; cursor: pointer; text-decoration: none; margin-right: 5px; }
        .edit-button { background-color: #28a745; color: white; }
        .delete-button { background-color: #dc3545; color: white; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Blog List</h1>

        @if (session('success'))
            <div class="success-message">{{ session('success') }}</div>
        @endif

        <a href="{{ route('posts.create') }}" class="create-link">Create New Blog</a>

        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Title</th>
                    <th>Content</th>
                    <th>Image</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($posts as $post)
                    <tr>
                        <td>{{ $post->id }}</td>
                        <td>{{ $post->title }}</td>
                        <td>{{ Str::limit($post->content, 50) }}</td>
                        <td>
                            @if ($post->image)
                                <img src="{{ asset('storage/' . $post->image) }}" alt="Post Image">
                            @else
                                No Image
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('posts.edit', $post->id) }}" class="edit-button">Edit</a>
                            <form action="{{ route('posts.destroy', $post->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="delete-button" onclick="return confirm('Confirm deletion?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" style="text-align: center;">No blogs found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>
</html>