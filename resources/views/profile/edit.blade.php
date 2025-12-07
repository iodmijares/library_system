@extends('layouts.app')

@section('title', 'Edit Profile')

@section('content')
    <div class="max-w-3xl mx-auto">
        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="bg-white shadow sm:rounded-lg overflow-hidden">
            @csrf
            
            <div class="px-4 py-5 sm:p-6 space-y-6">
                <div>
                    <h3 class="text-lg leading-6 font-medium text-gray-900">Profile Information</h3>
                    <p class="mt-1 text-sm text-gray-500">Update your personal information.</p>
                </div>

                <div class="grid grid-cols-1 gap-y-6 gap-x-4 sm:grid-cols-6">
                    
                    <!-- Photo -->
                    <div class="sm:col-span-6">
                        <label class="block text-sm font-medium text-gray-700">Photo</label>
                        <div class="mt-2 flex items-center">
                            <span class="h-12 w-12 rounded-full overflow-hidden bg-gray-100">
                                <img id="profile-photo-preview" src="{{ $user->profile_picture_url }}" alt="Current profile photo" class="h-full w-full object-cover">
                            </span>
                            <label for="profile_picture" class="ml-5 bg-white py-2 px-3 border border-gray-300 rounded-md shadow-sm text-sm leading-4 font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 cursor-pointer">
                                <span>Change</span>
                                <input id="profile_picture" name="profile_picture" type="file" class="sr-only" accept="image/*">
                            </label>
                        </div>
                    </div>

                    <!-- First Name -->
                    <div class="sm:col-span-2">
                        <label for="firstname" class="block text-sm font-medium text-gray-700">First Name</label>
                        <div class="mt-1">
                            <input type="text" name="firstname" id="firstname" value="{{ old('firstname', $user->firstname) }}" class="shadow-sm focus:ring-green-500 focus:border-green-500 block w-full sm:text-sm border-gray-300 rounded-md" required>
                        </div>
                    </div>

                    <!-- Middle Name -->
                    <div class="sm:col-span-2">
                        <label for="middlename" class="block text-sm font-medium text-gray-700">Middle Name</label>
                        <div class="mt-1">
                            <input type="text" name="middlename" id="middlename" value="{{ old('middlename', $user->middlename) }}" class="shadow-sm focus:ring-green-500 focus:border-green-500 block w-full sm:text-sm border-gray-300 rounded-md">
                        </div>
                    </div>

                    <!-- Last Name -->
                    <div class="sm:col-span-2">
                        <label for="lastname" class="block text-sm font-medium text-gray-700">Last Name</label>
                        <div class="mt-1">
                            <input type="text" name="lastname" id="lastname" value="{{ old('lastname', $user->lastname) }}" class="shadow-sm focus:ring-green-500 focus:border-green-500 block w-full sm:text-sm border-gray-300 rounded-md" required>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="sm:col-span-4">
                        <label for="email" class="block text-sm font-medium text-gray-700">Email address</label>
                        <div class="mt-1">
                            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" class="shadow-sm focus:ring-green-500 focus:border-green-500 block w-full sm:text-sm border-gray-300 rounded-md" required>
                        </div>
                    </div>

                    <!-- Password Section -->
                    <div class="sm:col-span-6 pt-6 border-t border-gray-200">
                        <h3 class="text-lg leading-6 font-medium text-gray-900">Change Password</h3>
                        <p class="mt-1 text-sm text-gray-500">Leave blank if you don't want to change it.</p>
                    </div>

                    <div class="sm:col-span-3">
                        <label for="password" class="block text-sm font-medium text-gray-700">New Password</label>
                        <div class="mt-1">
                            <input id="password" name="password" type="password" class="shadow-sm focus:ring-green-500 focus:border-green-500 block w-full sm:text-sm border-gray-300 rounded-md">
                        </div>
                    </div>

                    <div class="sm:col-span-3">
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirm Password</label>
                        <div class="mt-1">
                            <input id="password_confirmation" name="password_confirmation" type="password" class="shadow-sm focus:ring-green-500 focus:border-green-500 block w-full sm:text-sm border-gray-300 rounded-md">
                        </div>
                    </div>

                </div>
            </div>
            <div class="px-4 py-3 bg-gray-50 text-right sm:px-6">
                <button type="submit" class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                    Save Changes
                </button>
            </div>
        </form>
    </div>

    <script>
        document.getElementById('profile_picture').addEventListener('change', function(event) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('profile-photo-preview').src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        });
    </script>
@endsection
