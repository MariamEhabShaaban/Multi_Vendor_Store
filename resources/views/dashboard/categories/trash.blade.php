@extends('layouts.dashboard')

@section('title', 'Trashed Categories')

@section('breadcrumb')
    @parent
    <li class="breadcrumb-item active">Trashed Categories</li>
@endsection

@section('content')
    <div class="mb-5">
        <a href="{{ route('categories.index') }}" class="btn btn-small btn-outline-primary mr-2">Back</a>

    </div>

    <x-alert type="success" />
    <x-alert type="info" />


    <form action="{{ URL::current() }}" method="GET" class="d-flex justify-content-between mb-4">
        <x-form.input name="name" placeholder="Name" class="mx-2" :value="request('name')" />
        <x-form.select name="status" :options="[
            '' => 'All',
            'active' => 'Active',
            'archived' => 'Archived',
        ]" class="mx-2" :selected="request('status')" />
        <button class="btn btn-dark mx-2">Filter</button>
    </form>
    <table class="table">
        <thead>
            <tr>
                <th>image</th>
                <th>ID</th>
                <th>Name</th>
                <th>Status</th>
                <th>Deleted At</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($categories as $category)
                <tr>
                    <td>
                        <img src="{{ asset('storage/' . $category->image) }}" alt="" height="60">
                    </td>
                    <td>{{ $category->id }}</td>
                    <td><a href="{{ route('categories.show', $category->id) }}">{{ $category->name }}</a></td>
                    <td>{{ $category->status }}</td>
                    <td>{{ $category->deleted_at }}</td>
                    <td>
                        <form action="{{ route('categories.restore', $category->id) }}" method="POST"
                            style="display: inline">
                            @csrf
                            @method('PUT')
                            <button type="submit" class="btn btn-small btn-outline-success">Restore</button>
                        </form>

                        <form action="{{ route('categories.force-delete', $category->id) }}" method="POST"
                            style="display: inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-small btn-outline-danger">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8">No categories defined.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{ $categories->withQueryString()->links() }}

@endsection
