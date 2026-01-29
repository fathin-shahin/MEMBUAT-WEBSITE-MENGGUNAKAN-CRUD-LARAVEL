<x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Manage Posts
    </h2>
</x-slot>

<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg px-4 py-4">

            @if (session()->has('message'))
                <div class="bg-teal-100 border-t-4 border-teal-500 rounded-b text-teal-900 px-4 py-3 shadow-md my-3" role="alert">
                    <div class="flex">
                        <div>
                            <p class="text-sm">{{ session('message') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            <button wire:click="create()"
                class="bg-green-600 hover:bg-green-700 text-white font-bold py-1 px-4 rounded-lg shadow-lg my-4 text-lg">
                + Create New Post
            </button>

            <div class="inline-block ms-4 align-middle">
                <input wire:model="inputSearch" type="text" placeholder="Search posts..."
                    class="shadow appearance-none border rounded py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" />
                <button wire:click="performSearch" type="button" class="ms-2 inline-flex items-center px-3 py-2 bg-blue-500 text-white rounded">Search</button>
                <button wire:click="$set('inputSearch',''); $set('search','')" type="button" class="ms-2 inline-flex items-center px-3 py-2 bg-gray-200 rounded">Clear</button>
            </div>

            @if ($isOpen)
                @include('livewire.create')
            @endif

            <table class="table-fixed w-full">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="px-4 py-2 w-20">No</th>
                        <th class="px-4 py-2">Title</th>
                        <th class="px-4 py-2">Body</th>
                        {{-- <th class="px-4 py-2">Image</th> --}}
                        <th class="px-4 py-2">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($posts as $post)
                        <tr>
                            <td class="border px-4 py-2">{{ ($posts->currentPage() - 1) * $posts->perPage() + $loop->iteration }}</td>
                            <td class="border px-4 py-2">{{ $post->title }}</td>
                            <td class="border px-4 py-2">{{ $post->body }}</td>
                            {{-- <td class="border px-4 py-2">
                                @if($post->image)
                                    <img src="{{ asset('storage/' . $post->image) }}" alt="Post Image" class="w-16 h-16 object-cover">
                                @else
                                    No Image
                                @endif
                            </td> --}}
                            <td class="border px-4 py-2">
                                <button
                                    wire:click="edit({{ $post->id }})"
                                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-1 px-3 rounded">
                                    Edit
                                </button>

                                <button
                                    onclick="return confirm('Are you sure you want to delete this post?') || event.stopImmediatePropagation()"
                                    wire:click="delete({{ $post->id }})"
                                    class="bg-red-500 hover:bg-red-700 text-white font-bold py-1 px-3 rounded">
                                    Delete
                                </button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="mt-4">
                {{ $posts->links() }}
            </div>

        </div>
    </div>
</div>
