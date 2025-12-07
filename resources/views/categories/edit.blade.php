@extends('layouts.app')

@section('title', 'Edit Category')

@section('content')
    <div class="max-w-lg mx-auto mt-8">
        <form action="{{ route('categories.update', $category) }}" method="POST" class="bg-white shadow sm:rounded-lg overflow-hidden">
            @csrf
            @method('PUT')
            <div class="px-4 py-5 sm:p-6 space-y-6">
                <div>
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Edit Category</h3>
                    <p class="mt-1 text-sm text-gray-500">Update category details.</p>
                </div>

                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Category Name</label>
                    <div class="mt-1">
                        <input type="text" name="name" id="name" value="{{ $category->name }}" class="shadow-sm focus:ring-green-500 focus:border-green-500 block w-full sm:text-sm border-gray-300 rounded-md" required>
                    </div>
                </div>

                <div class="flex items-start">
                    <div class="flex items-center h-5">
                        <input id="isActive" name="isActive" type="checkbox" value="1" class="focus:ring-green-500 h-4 w-4 text-green-600 border-gray-300 rounded" {{ $category->isActive ? 'checked' : '' }}>
                    </div>
                    <div class="ml-3 text-sm">
                        <label for="isActive" class="font-medium text-gray-700">Active</label>
                        <p class="text-gray-500">Allow books to be assigned to this category.</p>
                    </div>
                </div>
            </div>
            <div class="px-4 py-3 bg-gray-50 text-right sm:px-6">
                <a href="{{ route('categories.index') }}" class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 mr-3">
                    Cancel
                </a>
                <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                    Update Category
                </button>
            </div>
        </form>
    </div>
@endsection
