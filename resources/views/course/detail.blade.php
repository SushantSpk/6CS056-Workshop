
<x-layouts.app title="Course Details">

    <h1 class="mb-6 text-2xl font-bold text-gray-900">Course Details</h1>

    <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm md:p-6">

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

            <p class="font-semibold text-gray-900">
                <strong class="block text-sm font-normal text-gray-500">ID:</strong>
                {{ $course->id }}
            </p>

            <p class="font-semibold text-gray-900">
                <strong class="block text-sm font-normal text-gray-500">Name:</strong>
                {{ $course->name }}
            </p>

            <p class="font-semibold text-gray-900 md:col-span-2">
                <strong class="block text-sm font-normal text-gray-500">Description:</strong>
                {{ $course->description }}
            </p>

            <p class="font-semibold text-gray-900">
                <strong class="block text-sm font-normal text-gray-500">Duration:</strong>
                {{ $course->duration }} weeks
            </p>

            <p class="font-semibold text-gray-900">
                <strong class="block text-sm font-normal text-gray-500">Fee:</strong>
                {{ number_format($course->fee, 2) }}
            </p>

            <p class="font-semibold text-gray-900">
                <strong class="block text-sm font-normal text-gray-500">Difficulty:</strong>
                {{ $course->difficulty }}
            </p>

            <p class="font-semibold text-gray-900">
                <strong class="block text-sm font-normal text-gray-500">Active:</strong>
                {{ $course->is_active ? 'Yes' : 'No' }}
            </p>

        </div>

        <div class="mt-6 flex flex-col gap-3 sm:flex-row">
            <a href="{{ route('courses.edit', $course) }}" class="w-full rounded-md bg-blue-600 px-4 py-2 text-center text-sm font-medium text-white hover:bg-blue-700 sm:w-auto">
                Edit Course
            </a>

            <a href="{{ route('courses.index') }}" class="w-full rounded-md border border-gray-300 bg-white px-4 py-2 text-center text-sm font-medium text-gray-700 hover:bg-gray-50 sm:w-auto">
                Back to Courses
            </a>
        </div>

    </div>

</x-layouts.app>
