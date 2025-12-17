<div>

<form action="{{ route('post.store') }}" method="POST">
    @csrf
    <input type="text" name="title">
    <input type="text" name="description">
    <input type="number" name="price">
    <button type="submit">Submit</button>
</form></div>
