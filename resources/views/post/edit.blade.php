<div>

<h1>edit</h1>
<form action="{{ route('post.update', $post) }}" method="POST">
    @csrf
      @method('PUT')
    <input type="text"  value="{{$post->id}}" >
    <input type="text"  value="{{$post->title}}" name="title">
    <input type="text"  value="{{$post->description}}" name="description">
    <input type="number"  value="{{$post->price}}" name="price">
    <button type="submit">Submit</button>
</form>
</div>
