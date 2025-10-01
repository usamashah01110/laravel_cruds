@extends('includes.main')
@section('content')
    {!! $title !!}
    <a href="{{ route('post.create') }}" class="btn btn-outline-success"> Create Post</a>
    <table class="table mt-5">
        <thead>
        <tr>
            <th scope="col">id</th>
            <th scope="col">Title</th>
            <th scope="col">Description</th>
            <th scope="col">Image</th>
            <th scope="col">Tags</th>
            <th scope="col">Action</th>
        </tr>
        </thead>
        <tbody>
        @foreach($records as $record)
        <tr>
            <th scope="row">{{ $record->id }}</th>
            <td>{{ $record->title }}</td>
            <td>{{ substr($record->description, 0, 50) }} ....</td>
            <td><img src="{{ asset($record->image_path) }}" alt="" width="100px" height="100px"></td>
            <td>{{ $record->tags }}</td>
            <td>
                <a href="{{ route('post.view', $record->id) }}" class="btn btn-outline-warning"> View </a>
                <a href="{{ route('post.edit', $record->id) }}" class="btn btn-outline-success"> Edit </a>
                <a href="{{ route('post.delete', $record->id) }}" class="btn btn-outline-danger"> Delete </a>
            </td>
        </tr>
        @endforeach

        </tbody>
    </table>  

@endsection

