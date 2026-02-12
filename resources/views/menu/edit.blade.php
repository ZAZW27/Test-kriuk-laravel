<x-app-layout>
    <div class="py-12 max-w-3xl mx-auto">
        <form action="{{ route('menus.update', $menu->id) }}" method="POST" class="bg-slate-800 p-6 shadow rounded flex flex-col gap-6">
            @csrf
            @method('PUT')

            <div>
                <label class="text-slate-300 font-semibold">Dish Name</label>
                <input 
                    value="{{ $menu->name }}"
                    type="text" name="name" class="w-full bg-slate-700/50 border-gray-600 text-white rounded">
            </div>
            <div>
                <label class="text-slate-300 font-semibold">Price</label>
                <input 
                    value="{{ $menu->price }}"
                    type="number" name="price" class="w-full bg-slate-700/50 border-gray-600 text-white rounded">
            </div>
            <div>
                <label class="text-slate-300 font-semibold">Quantity</label>
                <input 
                    value="{{ $menu->quantity }}"
                    type="number" name="quantity" class="w-full bg-slate-700/50 border-gray-600 text-white rounded">
            </div>
            <button class="bg-blue-500 text-white px-4 py-2 rounded">Update Dish</button>
        </form>
    </div>
</x-app-layout>