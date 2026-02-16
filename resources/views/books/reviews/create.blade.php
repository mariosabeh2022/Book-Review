@extends('layouts.app')

@section('content')
<h1 class="mb-10 text-2xl front-bold">Add Review For {{ $book->title }}</h1>
<form action="{{ route('books.reviews.store', $book) }}" method="POST" class="space-y-4">
    @csrf
    <div>
        <div>
            <label for="review">Review:</label>
            <textarea name="review" id="review" rows="5" required class="input mb-4" placeholder="Review goes here">{{ old('review') }}</textarea>
        </div>
        <label for="rating">Rating</label>
        <select name="rating" id="rating" required class="input">
            <option value="">Select a rating</option>
            @for ($i = 1; $i <= 5; $i++)
                <option value="{{ $i }}" {{ old('rating') == $i ? 'selected' : '' }}>{{ $i }}</option>
                @endfor
        </select>
        <button type="submit" class="btn">Add Review</button>
    </div>
</form>
@endsection