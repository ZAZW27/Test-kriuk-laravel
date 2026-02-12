<x-app-layout>
    <div class="py-12 max-w-7xl mx-auto sm:px-6 lg:px-8">
        <a href="{{ route('menus.create') }}" class="bg-blue-500 text-white px-4 py-2 rounded">Add New Dish</a>
        <div class="bg-white shadow-sm sm:rounded-lg mt-6 p-6">
            <table class="w-full text-left">
                <thead>
                    <tr class="border-b">
                        <th>ID</th><th>Name</th><th>Price</th><th>Qty</th><th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($menus as $menu)
                    <tr class="border-b">
                        <td>{{ $menu->id }}</td>
                        <td>{{ $menu->name }}</td>
                        <td>{{ $menu->price }}</td>
                        <td>{{ $menu->quantity }}</td>
                        <td class="flex gap-2 py-2">
                            <a href="{{ route('menus.edit', $menu->id) }}" class="text-yellow-600">Edit</a>
                            <form action="{{ route('menus.destroy', $menu->id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button class="text-red-600">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>