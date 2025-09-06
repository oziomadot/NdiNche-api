@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-r from-black via-red-600 to-green-600 flex items-center justify-center text-white">
    <div class="w-full max-w-md bg-black/30 backdrop-blur-md rounded-xl p-8 shadow-2xl">
        <h1 class="text-center text-2xl font-bold mb-6 text-white">
            Ndi-Nche Anti Kidnapping and Emergency Rescue Security Outfit
        </h1>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            @if ($errors->any())
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
        <strong>Whoops! Something went wrong.</strong>
        <ul class="mt-2 list-disc list-inside text-sm">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

            <div class="mb-4">
                <label for="userId" class="block text-sm font-medium text-white">Staff ID</label>
                <input id="staffid" type="text" name="staffid" required autofocus
                    class="w-full px-4 py-2 mt-1 bg-gray-900 text-white border border-gray-700 rounded focus:outline-none focus:ring-2 focus:ring-green-400">
            </div>

            <div class="mb-6">
                <label for="password" class="block text-sm font-medium text-white">Password</label>
                <input id="password" type="password" name="password" required
                    class="w-full px-4 py-2 mt-1 bg-gray-900 text-white border border-gray-700 rounded focus:outline-none focus:ring-2 focus:ring-green-400">
            </div>


            <div class="flex items-center justify-between">
                <button type="submit"
                    class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                    Login
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
