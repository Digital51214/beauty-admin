@extends('app')

@section('content')
<h1 class="text-2xl font-bold mb-6 text-gray-800">AI-Assisted Review Moderation</h1>

<div class="space-y-4">
    <div class="bg-white p-6 rounded-xl border-l-8 border-red-500 shadow-sm">
        <div class="flex justify-between items-start">
            <div>
                <span class="bg-red-100 text-red-700 text-xs font-bold px-2 py-1 rounded">AI Flagged: Profanity Detected</span>
                <p class="mt-2 text-gray-700 italic">"The service was terrible and the staff was very [Abusive Language]..."</p>
                <div class="mt-4 text-xs text-gray-400">
                    User: **Sarah J.** | Target: **Royal Fleet Nails** | Date: 14 March 2026
                </div>
            </div>
            <div class="flex space-x-2">
                <button class="bg-gray-100 px-4 py-2 rounded text-sm font-bold text-gray-600 hover:bg-gray-200">Keep It</button>
                <button class="bg-red-500 px-4 py-2 rounded text-sm font-bold text-white hover:bg-red-600">Delete Review</button>
            </div>
        </div>
    </div>

    <div class="bg-white p-6 rounded-xl border-l-8 border-green-500 shadow-sm">
        <div class="flex justify-between items-start">
            <div>
                <span class="bg-green-100 text-green-700 text-xs font-bold px-2 py-1 rounded">Verified Review</span>
                <p class="mt-2 text-gray-700">"Amazing experience! London's best makeup artist. Highly recommended."</p>
                <div class="mt-4 text-xs text-gray-400">
                    User: **Sumera H.** | Target: **EstatePro Beauty** | Rating: ⭐⭐⭐⭐⭐
                </div>
            </div>
            <button class="text-gray-400 hover:text-red-500 font-bold">Delete</button>
        </div>
    </div>
</div>
@endsection