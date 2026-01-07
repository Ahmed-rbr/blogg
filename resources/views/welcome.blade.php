<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Home
        </h2>
    </x-slot>

    <div class="container grid grid-cols-2 gap-6 p-6">
        @forelse ($blogs as $blog)
            <div class="flex flex-col gap-3 border rounded-lg p-4 shadow">
                <img src="{{ $blog->pic }}" alt="{{ $blog->title }}" class="rounded">
<div class="flex items-center justify-between">       
    
    <h2  class="text-xl hover:underline hover:text-red-500 font-bold">{{ $blog->title }}</h2>
    <span class="text-base text-gray-600">Last update: {{$blog->updated_at->diffForHumans()}}</span>
</div>
                <span class="text-sm text-gray-500">{{ $blog->topic }}</span>
                <p class="p-2">{{ Str::limit($blog->content,200) }} <a class="text-red-500 underline hover:text-red-700 font-bold text-xl" href="{{ route('blog.show',$blog) }}">Read more</a></p>

            </div>
        @empty
            <p class="col-span-2 text-center text-gray-500">No blogs found.</p>
        @endforelse
    </div>

    <div class="p-6">
    </div>
</x-app-layout>
