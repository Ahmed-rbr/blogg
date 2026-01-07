<x-app-layout>
 <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            single blog
        </h2>
    </x-slot>

     <div class="flex mt-6 container max-w-4xl m-auto flex-col gap-3 border rounded-lg p-4 shadow">
                <img src="{{ $blog->pic }}" alt="{{ $blog->title }}" class="rounded">
<div class="flex items-center justify-between">                <h1 class="text-xl font-bold">{{ $blog->title }}</h1>
    <span class="text-base text-gray-600">Last update: {{$blog->updated_at}}</span>
</div>
                <span class="text-sm text-gray-500">{{ $blog->topic }}</span>
                <p>{{ $blog->content }}</p>
           @can('update',$blog)
               
     <div class="flex m-auto container gap-4 justify-end  items-center">
<a href="{{ route('blog.edit',$blog) }}" class="bg-blue-600 rounded text-white self-center focus:outline-none py-2 px-6 font-medium" >edit</a>
<form action="{{ route('blog.destroy',$blog) }}" method="POST">
    @csrf
    @method('DELETE')
    <button onclick="return confirm('are you sure?')" class="bg-red-600 rounded text-white self-center focus:outline-none py-2 px-6 font-medium" type="submit" >Delete</button>

</form>

            </div>       
                @endcan         

            </div>

           
</x-app-layout>

