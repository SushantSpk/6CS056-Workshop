
<x-layouts.app title="Student Details">

    <h1 class="mb-6 text-2xl font-bold text-gray-900">Student Details</h1>

    <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm md:p-6">

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

            <p class="font-semibold text-gray-900">
                <strong class="block text-sm font-normal text-gray-500">ID:</strong>
                {{ $student->id }}
            </p>

            <p class="font-semibold text-gray-900">
                <strong class="block text-sm font-normal text-gray-500">Name:</strong>
                {{ $student->name }}
            </p>

            <p class="font-semibold text-gray-900">
                <strong class="block text-sm font-normal text-gray-500">Email:</strong>
                {{ $student->email }}
            </p>

            <p class="font-semibold text-gray-900">
                <strong class="block text-sm font-normal text-gray-500">Phone:</strong>
                {{ $student->phone }}
            </p>

            <p class="font-semibold text-gray-900 md:col-span-2">
                <strong class="block text-sm font-normal text-gray-500">Address:</strong>
                {{ $student->address }}
            </p>

            <p class="font-semibold text-gray-900">
                <strong class="block text-sm font-normal text-gray-500">Date of Birth:</strong>
                {{ $student->date_of_birth?->format('d M Y') }}
            </p>

            <p class="font-semibold text-gray-900">
                <strong class="block text-sm font-normal text-gray-500">Age:</strong>
                {{ $student->age ?? 'Not available' }}
            </p>

        </div>

        <div class="mt-6 flex flex-col gap-3 sm:flex-row">
            <a href="{{ route('students.edit', $student) }}" class="w-full rounded-md bg-blue-600 px-4 py-2 text-center text-sm font-medium text-white hover:bg-blue-700 sm:w-auto">
                Edit Student
            </a>

            <a href="{{ route('students.index') }}" class="w-full rounded-md border border-gray-300 bg-white px-4 py-2 text-center text-sm font-medium text-gray-700 hover:bg-gray-50 sm:w-auto">
                Back to Students
            </a>
        </div>

    </div>

</x-layouts.app>
