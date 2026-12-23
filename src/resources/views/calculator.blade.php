
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Laravel Calculator</title>

    <!-- Tailwind CSS - development CDN -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>

    <!-- Preline UI -->
    <script defer src="https://cdn.jsdelivr.net/npm/preline@latest/dist/preline.min.js"></script>
</head>

<body class="min-h-screen bg-gray-950 flex items-center justify-center p-6">

    <div class="w-full max-w-md bg-gray-900 border border-gray-800 rounded-2xl p-8 shadow-xl">

        <div class="text-center mb-8">
            <h1 class="text-3xl font-bold text-white">
                Calculator
            </h1>

            <p class="text-gray-400 mt-2">
                Add two numbers using Laravel
            </p>
        </div>

        <form action="{{ route('calculator.calculate') }}"
              method="POST"
              class="space-y-5">

            @csrf

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">
                    First Number
                </label>

                <input
                    type="number"
                    step="any"
                    name="first_number"
                    value="{{ old('first_number') }}"
                    placeholder="Enter first number"
                    class="w-full rounded-lg bg-gray-800 border border-gray-700 text-white px-4 py-3 focus:ring-2 focus:ring-blue-500 outline-none"
                    required
                >

                @error('first_number')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-300 mb-2">
                    Second Number
                </label>

                <input
                    type="number"
                    step="any"
                    name="second_number"
                    value="{{ old('second_number') }}"
                    placeholder="Enter second number"
                    class="w-full rounded-lg bg-gray-800 border border-gray-700 text-white px-4 py-3 focus:ring-2 focus:ring-blue-500 outline-none"
                    required
                >

                @error('second_number')
                    <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <button
                type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg transition">
                Calculate Sum
            </button>

        </form>

        @if($result !== null)
            <div class="mt-6 bg-green-500/10 border border-green-500/30 rounded-lg p-5 text-center">
                <p class="text-green-400 text-sm">Server Result</p>

                <p class="text-3xl font-bold text-white mt-2">
                    {{ $result }}
                </p>
            </div>
        @endif

    </div>

</body>
</html>
