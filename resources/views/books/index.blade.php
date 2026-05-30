<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('List Book') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="flex justify-end m-4">
                    <x-primary-button tag="a" href="{{ route('books.create') }}" target="blank">
                        Add Book
                    </x-primary-button>

                    <x-primary-button
                    x-data=""
                    x-on:click.prevent="$dispatch('open-modal','book-import')">import</x-primary-button>
        

                    <x-primary-button tag="a" href="{{ route('books.export') }}">
                        Export Book
                    </x-primary-button>
                    <x-primary-button tag="a" href="{{ route('print-pdf') }}">
                        Print Books 
                    </x-primary-button>
                </div>
                <x-table>
                    <x-slot name="head">
                        <th>Title</th>
                        <th>Author</th>
                        <th>Year</th>
                        <th>Publisher</th>
                        <th>City</th>
                        <th>Cover</th>
                        <th>Bookshelf</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </x-slot>
                    <x-slot name="body">
                        @foreach ($books as $book)
                            <tr>
                                <td>{{ $book->title }}</td>
                                <td>{{ $book->author }}</td>
                                <td>{{ $book->year }}</td>
                                <td>{{ $book->publisher }}</td>
                                <td>{{ $book->city }}</td>
                                <td>
                                    <img src="{{ asset('storage/cover_buku/'.$book->cover) }}" alt="Cover" width="100px">
                                </td>
                                <td>{{ $book->bookshelf->name}}</td>
                                <td>
                                    @if($book->status == 'Tersedia')
                                        <span class="px-2 py-1 bg-green-500 text-white rounded">
                                            Tersedia
                                        </span>
                                    @elseif($book->status == 'Dipinjam')
                                        <span class="px-2 py-1 bg-yellow-500 text-white rounded">
                                            Dipinjam
                                        </span>
                                    @elseif($book->status == 'Rusak')
                                        <span class="px-2 py-1 bg-red-500 text-white rounded">
                                            Rusak
                                        </span>
                                    @elseif($book->status == 'Hilang')
                                        <span class="px-2 py-1 bg-gray-800 text-white rounded">
                                            Hilang
                                        </span>
                                    @else
                                        <span class="px-2 py-1 bg-blue-500 text-white rounded">
                                            Maintenance
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <x-primary-button tag="a" href="{{ route('books.show', $book->id) }}">
                                        Edit
                                    </x-primary-button>
                                    <x-danger-button>Delete</x-danger-button>
                                </td>
                            </tr>
                        @endforeach
                    </x-slot>
                </x-table>
            </div>
        </div>
    </div>


    <x-modal name="book-import">

    <form method="POST"
        action="{{ route('books.import') }}"
        enctype="multipart/form-data"
        class="p-6">

        @csrf

        <div>
            <x-input-label
                for="file"
                value="File" />
            <input
                type="file"
                name="file"
                id="file"
                class="border rounded w-full p-2 mt-2"
                required>
        </div>

        <div class="mt-4 flex justify-end">

            <x-primary-button>
                Upload
            </x-primary-button>

        </div>

    </form>

</x-modal>
</x-app-layout>
