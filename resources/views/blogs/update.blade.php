<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Blog Post</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f4f4f4; }
        .container { max-width: 700px; margin: 0 auto; background-color: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        h1 { text-align: center; margin-bottom: 30px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input[type="text"], textarea, input[type="file"] { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
        textarea { resize: vertical; min-height: 100px; }
        .current-image img { max-width: 150px; height: auto; border-radius: 4px; border: 1px solid #ccc; padding: 2px; margin-bottom: 10px; }
        .submit-button { background-color: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer; }
        .back-link { color: #6c757d; text-decoration: none; margin-left: 10px; }
        .error-message { color: red; font-size: 0.9em; margin-top: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <h1>Edit Blog Post</h1>

        <form action="{{ route('posts.update', $post->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="form-group">
                <label for="title">Title:</label>
                <input type="text" name="title" id="title" value="{{ old('title', $post->title) }}" required>
                @error('title')<div class="error-message">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="content">Content:</label>
                <textarea name="content" id="content" required>{{ old('content', $post->content) }}</textarea>
                @error('content')<div class="error-message">{{ $message }}</div>@enderror
            </div>

            <div class="form-group">
                <label>Current Image:</label>
                <div class="current-image">
                    @if ($post->image)
                        <img src="{{ asset('storage/' . $post->image) }}" alt="Current Image">
                    @else
                        No current image.
                    @endif
                </div>
            </div>

            <div class="form-group">
                <label for="image">New Image (Optional):</label>
                <input type="file" name="image" id="image" accept="image/*">
                @error('image')<div class="error-message">{{ $message }}</div>@enderror
            </div>

            <div>
                <button type="submit" class="submit-button">Update Blog</button>
                <a href="{{ route('posts.index') }}" class="back-link">Back to List</a>
            </div>
        </form>
    </div>
</body>
</html>