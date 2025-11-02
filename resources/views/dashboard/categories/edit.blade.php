@extends('layouts.dashboard')

@section('title', 'Categories')

@section('breadcrumb')
    @parent
    <li class="breadcrumb-item active">Categories</li>
@endsection

@section('content')

    <form action="{{ route('categories.update', $category) }}" method="post" enctype="multipart/form-data">
        @csrf
        @method('put')
        @include('dashboard.categories._form', [
            'button_label' => 'Update',
        ])


    </form>
@endsection
