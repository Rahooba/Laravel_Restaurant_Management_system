@extends('layouts.admin-layout')
@section('title', 'Categories')
@section('content')
<h2 class="text-center">Categories List Page</h2>
@if(session('success'))
 <div class="alert alert-success">
 {{ session('success') }}
 </div>
@elseif(session('del'))
 <div class="alert alert-danger">
     {{ session('del') }}
</div>
@endif
<table class="table table-bordered">
 <thead>
 <tr>
 <th>Name</th>
 <th>Slug</th>
 <th>Actions</th>
 </tr>
 </thead>
<tbody>
 @foreach ($categories as $category)
 <tr>
 <td>{{ $category->name }}</td>
 <td>{{ $category->slug }}</td>

<td>
 <a href="{{ route('categories.edit', $category) }}" class="btn
btn-warning btn-sm">Edit</a>
 <form action="{{ route('categories.destroy', $category) }}"
method="POST" class="d-inline">
 @csrf @method('DELETE')

<button class="btn btn-danger btn-sm" onclick="return
confirm('Delete?')">Delete</button>

 </form>
 </td>
 </tr>
 @endforeach
 </tbody>
</table>
<a href="{{route('categories.create')}}" class="btn btn-primary">Add Category</a>
@endsection
