<nav class="bg-white border-b">
    <div class="container mx-auto flex gap-6">
        @foreach($categories as $category)
            <div class="relative group">
                <a href="{{ route('category.show', $category->slug) }}" class="font-bold">
                    {{ $category->name }}
                </a>

                <div class="absolute right-0 hidden group-hover:block bg-white shadow-lg p-4 min-w-[200px]">
                    @foreach($category->subCategories as $sub)
                        <a href="#" class="block py-1 hover:text-red-600">
                            {{ $sub->name }}
                        </a>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</nav>
