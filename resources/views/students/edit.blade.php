@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')
    <div class="max-w-3xl mx-auto">
        <form action="{{ route('students.update', $student) }}" method="POST" enctype="multipart/form-data" class="bg-white shadow sm:rounded-lg overflow-hidden">
            @csrf
            @method('PUT')
            <div class="px-4 py-5 sm:p-6 space-y-6">
                <div>
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Edit Information</h3>
                    <p class="mt-1 text-sm text-gray-500">Update student details.</p>
                </div>

                <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                    <!-- ID Number -->
                    <div class="sm:col-span-2">
                        <label for="student_id" class="block text-sm font-medium text-gray-700">Student ID</label>
                        <div class="mt-1">
                            <input type="text" name="student_id" id="student_id" value="{{ $student->student_id }}" class="shadow-sm focus:ring-green-500 focus:border-green-500 block w-full sm:text-sm border-gray-300 rounded-md" required>
                        </div>
                    </div>

                    <!-- First Name -->
                    <div class="sm:col-span-2">
                        <label for="firstname" class="block text-sm font-medium text-gray-700">First Name</label>
                        <div class="mt-1">
                            <input type="text" name="firstname" id="firstname" value="{{ $student->firstname }}" class="shadow-sm focus:ring-green-500 focus:border-green-500 block w-full sm:text-sm border-gray-300 rounded-md" required>
                        </div>
                    </div>

                    <!-- Last Name -->
                    <div class="sm:col-span-2">
                        <label for="lastname" class="block text-sm font-medium text-gray-700">Last Name</label>
                        <div class="mt-1">
                            <input type="text" name="lastname" id="lastname" value="{{ $student->lastname }}" class="shadow-sm focus:ring-green-500 focus:border-green-500 block w-full sm:text-sm border-gray-300 rounded-md" required>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="sm:col-span-6">
                        <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
                        <div class="mt-1">
                            <input id="email" name="email" type="email" value="{{ old('email', $student->email) }}" class="shadow-sm focus:ring-green-500 focus:border-green-500 block w-full sm:text-sm border-gray-300 rounded-md">
                        </div>
                    </div>

                    <!-- Course -->
                    <div class="sm:col-span-3">
                        <label for="course" class="block text-sm font-medium text-gray-700">Course</label>
                        <div class="mt-1">
                            <select id="course" name="course" class="shadow-sm focus:ring-green-500 focus:border-green-500 block w-full sm:text-sm border-gray-300 rounded-md">
                                @foreach(['BSIT', 'BSCS', 'BSIS', 'BSEd', 'BSBA'] as $course)
                                    <option value="{{ $course }}" {{ $student->course == $course ? 'selected' : '' }}>{{ $course }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Year Level -->
                    <div class="sm:col-span-3">
                        <label for="year_level" class="block text-sm font-medium text-gray-700">Year Level</label>
                        <div class="mt-1">
                            <select id="year_level" name="year_level" class="shadow-sm focus:ring-green-500 focus:border-green-500 block w-full sm:text-sm border-gray-300 rounded-md">
                                @foreach([1, 2, 3, 4] as $year)
                                    <option value="{{ $year }}" {{ $student->year_level == $year ? 'selected' : '' }}>{{ $year }}st Year</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <!-- Current Photo -->
                    <div class="sm:col-span-6">
                        <label class="block text-sm font-medium text-gray-700">Current Photo</label>
                        <div class="mt-2 flex items-center">
                            <span class="h-12 w-12 rounded-full overflow-hidden bg-gray-100">
                                <img src="{{ $student->profile_picture_url }}" alt="Current profile photo" class="h-full w-full object-cover">
                            </span>
                        </div>
                    </div>

                    <!-- New Photo -->
                    <div class="sm:col-span-6">
                        <label class="block text-sm font-medium text-gray-700">New Photo</label>
                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md hover:border-gray-400 transition-colors relative">
                            <div id="upload-placeholder" class="space-y-1 text-center">
                                <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <div class="flex text-sm text-gray-600">
                                    <label for="profile_picture" class="relative cursor-pointer bg-white rounded-md font-medium text-green-600 hover:text-green-500 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-green-500">
                                        <span>Upload a file</span>
                                        <input id="profile_picture" name="profile_picture" type="file" class="sr-only" accept="image/*">
                                    </label>
                                    <p class="pl-1">or drag and drop</p>
                                </div>
                                <p class="text-xs text-gray-500">PNG, JPG up to 5MB</p>
                            </div>
                            <div id="image-preview-container" class="hidden w-full h-24 flex justify-center items-center relative">
                                <img id="image-preview" class="max-h-20 object-contain rounded-md" />
                                <button type="button" id="remove-image" class="absolute top-2 right-2 bg-red-500 text-white rounded-full p-1 hover:bg-red-600 focus:outline-none">
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="px-4 py-3 bg-gray-50 text-right sm:px-6">
                <a href="{{ route('students.index') }}" class="inline-flex justify-center py-2 px-4 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 mr-3">
                    Cancel
                </a>
                <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                    Update Student
                </button>
            </div>
        </form>
    </div>

    <script>
        const fileInput = document.getElementById('profile_picture');
        const uploadPlaceholder = document.getElementById('upload-placeholder');
        const imagePreviewContainer = document.getElementById('image-preview-container');
        const imagePreview = document.getElementById('image-preview');
        const removeImageBtn = document.getElementById('remove-image');

        fileInput.addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    imagePreview.src = e.target.result;
                    uploadPlaceholder.classList.add('hidden');
                    imagePreviewContainer.classList.remove('hidden');
                }
                reader.readAsDataURL(file);
            }
        });

        removeImageBtn.addEventListener('click', function() {
            fileInput.value = '';
            imagePreview.src = '#';
            imagePreviewContainer.classList.add('hidden');
            uploadPlaceholder.classList.remove('hidden');
        });
    </script>
@endsection
