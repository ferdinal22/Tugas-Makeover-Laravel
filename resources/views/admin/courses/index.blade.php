<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-row justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Manage Courses') }}
            </h2>

            <a href="{{ route('admin.courses.create') }}"
                class="font-bold py-4 px-6 bg-indigo-700 text-white rounded-full">
                Add New
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-5 p-4 bg-green-100 text-green-700 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-10 flex flex-col gap-y-5">

                @forelse($courses as $course)

                <div class="item-card flex flex-col md:flex-row justify-between items-center gap-y-6">

                    <div class="flex items-center gap-4">

                        <img src="{{ Storage::url($course->thumbnail) }}"
                            class="rounded-2xl object-cover w-[120px] h-[90px]"
                            alt="thumbnail">

                        <div>
                            <h3 class="text-xl font-bold text-indigo-900">
                                {{ $course->name }}
                            </h3>

                            <p class="text-gray-500">
                                {{ $course->category->name }}
                            </p>
                        </div>

                    </div>

                    <div class="hidden md:block">
                        <p class="text-gray-500 text-sm">
                            Students
                        </p>

                        <h3 class="font-bold text-xl">
                            {{ $course->students->count() }}
                        </h3>
                    </div>

                    <div class="hidden md:block">
                        <p class="text-gray-500 text-sm">
                            Videos
                        </p>

                        <h3 class="font-bold text-xl">
                            {{ $course->videos->count() }}
                        </h3>
                    </div>

                    <div class="hidden md:block">
                        <p class="text-gray-500 text-sm">
                            Teacher
                        </p>

                        <h3 class="font-bold text-xl">
                            {{ $course->teacher->user->name }}
                        </h3>
                    </div>

                    <div class="flex gap-3">

                        <a href="{{ route('admin.courses.edit',$course) }}"
                            class="font-bold py-4 px-6 bg-indigo-700 text-white rounded-full">
                            Manage
                        </a>

                        <form action="{{ route('admin.courses.destroy',$course) }}"
                            method="POST">

                            @csrf
                            @method('DELETE')

                            <button
                                onclick="return confirm('Yakin ingin menghapus course ini?')"
                                class="font-bold py-4 px-6 bg-red-700 text-white rounded-full">

                                Delete

                            </button>

                        </form>

                    </div>

                </div>

                @empty

                <div class="text-center text-gray-500">
                    Belum ada data course.
                </div>

                @endforelse

            </div>

        </div>
    </div>
</x-app-layout>