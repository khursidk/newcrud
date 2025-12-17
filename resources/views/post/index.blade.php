<div>
<h1>all  post</h1>
<table>
    <thead>
        <tr>
            <th>title</th>
            <th>description</th>
            <th>price</th>
            <th>action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($posts as $post)
<tr>
            <th>{{$post->title}}</th>
            <th>{{$post->description}}</th>
            <th>{{$post->price}}</th>
            <th> <a href="{{ route('post.edit', $post) }}">Edit</a></th>
            <th><form action="{{route('post.destroy',$post)}}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit">delete</button>
            </form></th>
        </tr>
        @endforeach
    </tbody>
</table>
</div>
