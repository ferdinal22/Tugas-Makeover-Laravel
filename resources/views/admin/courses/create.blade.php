<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('New Course') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden p-10 shadow-sm sm:rounded-lg">

                @if ($errors->any())
                    <div class="mb-5">
                        @foreach ($errors->all() as $error)
                            <div class="py-2 px-4 mb-2 rounded-lg bg-red-500 text-white">
                                {{ $error }}
                            </div>
                        @endforeach
                    </div>
                @endif

                <form method="POST"
                      action="{{ route('admin.courses.store') }}"
                      enctype="multipart/form-data">

                    @csrf

                    {{-- Nama Course --}}
                    <div>
                        <x-input-label for="name" :value="__('Course Name')" />
                        <x-text-input
                            id="name"
                            class="block mt-1 w-full"
                            type="text"
                            name="name"
                            :value="old('name')"
                            required />
                    </div>

                    {{-- Thumbnail --}}
                    <div class="mt-4">
                        <x-input-label for="thumbnail" :value="__('Thumbnail')" />
                        <input
                            type="file"
                            name="thumbnail"
                            id="thumbnail"
                            class="block mt-2 w-full border rounded-lg p-2">
                    </div>

                    {{-- Teacher --}}
                    <div class="mt-4">
                        <x-input-label for="teacher_id" :value="__('Teacher')" />

                        <select
                            name="teacher_id"
                            id="teacher_id"
                            class="py-3 rounded-lg pl-3 w-full border border-slate-300">

                            <option value="">Choose Teacher</option>

                            @forelse($teachers as $teacher)
                                <option
                                    value="{{ $teacher->id }}"
                                    {{ old('teacher_id') == $teacher->id ? 'selected' : '' }}>
                                    {{ $teacher->user->name }}
                                </option>
                            @empty
                                <option disabled>Tidak ada data teacher</option>
                            @endforelse

                        </select>
                    </div>

                    {{-- Category --}}
                    <div class="mt-4">
                        <x-input-label for="category_id" :value="__('Category')" />

                        <select
                            name="category_id"
                            id="category_id"
                            class="py-3 rounded-lg pl-3 w-full border border-slate-300">

                            <option value="">Choose Category</option>

                            @forelse($categories as $category)
                                <option
                                    value="{{ $category->id }}"
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @empty
                                <option disabled>Tidak ada category</option>
                            @endforelse

                        </select>
                    </div>

                    {{-- Difficulty --}}
                    <div class="mt-4">
                        <x-input-label for="difficulty" :value="__('Difficulty')" />

                        <select
                            name="difficulty"
                            id="difficulty"
                            class="py-3 rounded-lg pl-3 w-full border border-slate-300">

                            <option value="">Choose Difficulty</option>
                            <option value="Beginner">Beginner</option>
                            <option value="Intermediate">Intermediate</option>
                            <option value="Advanced">Advanced</option>

                        </select>
                    </div>

                    {{-- About --}}
                    <div class="mt-4">
                        <x-input-label for="about" :value="__('About')" />

                        <textarea
                            name="about"
                            id="about"
                            rows="5"
                            class="border border-slate-300 rounded-xl w-full">{{ old('about') }}</textarea>
                    </div>

                    <hr class="my-5">

                    {{-- Keypoints --}}
                    <div class="mt-4">

                        <div class="flex flex-col gap-y-4">
                            <x-input-label
                                for="keypoints"
                                :value="__('Course Keypoints')" />

                            @for ($i = 0; $i < 4; $i++)
                                <input
                                    type="text"
                                    name="course_keypoints[]"
                                    class="py-3 rounded-lg border border-slate-300"
                                    placeholder="Write keypoint {{ $i+1 }}">
                            @endfor
                        </div>

                    </div>

                    <div class="flex items-center justify-end mt-6">

                        <button
                            type="submit"
                            class="font-bold py-4 px-6 bg-indigo-700 text-white rounded-full">

                            Add New Course

                        </button>

                    </div>

                </form>

            </div>
        </div>
    </div>
</x-app-layout>