@extends('layouts.app')

@section('title', 'Student Profile')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="bg-white shadow overflow-hidden sm:rounded-lg">
            <div class="px-4 py-5 sm:px-6 flex items-center justify-between">
                <div class="flex items-center">
                    <img class="h-16 w-16 rounded-full object-cover border-2 border-gray-200" src="{{ $student->profile_picture_url }}" alt="">
                    <div class="ml-4">
                        <h3 class="text-lg leading-6 font-medium text-gray-900">
                            {{ $student->lastname }}, {{ $student->firstname }}
                        </h3>
                        <p class="mt-1 max-w-2xl text-sm text-gray-500">
                            Student
                        </p>
                    </div>
                </div>
                <div>
                    <a href="{{ route('students.edit', $student) }}" class="inline-flex items-center px-3 py-1.5 border border-gray-300 shadow-sm text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                        Edit Profile
                    </a>
                </div>
            </div>
            <div class="border-t border-gray-200">
                <dl>
                    <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                        <dt class="text-sm font-medium text-gray-500">
                            Student ID
                        </dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2 font-mono">
                            {{ $student->student_id }}
                        </dd>
                    </div>
                    <div class="bg-white px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                        <dt class="text-sm font-medium text-gray-500">
                            Course & Year
                        </dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                            {{ $student->course }} - {{ $student->year_level }}
                        </dd>
                    </div>
                    <div class="bg-gray-50 px-4 py-5 sm:grid sm:grid-cols-3 sm:gap-4 sm:px-6">
                        <dt class="text-sm font-medium text-gray-500">
                            Email address
                        </dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                            {{ $student->email ?? 'N/A' }}
                        </dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
@endsection
