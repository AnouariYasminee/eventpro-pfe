@if(session('success'))
    <div class="mx-6 mt-4 p-4 bg-green-900/30 border border-green-700
                text-green-300 rounded-lg text-sm flex items-center gap-2">
        <span>✅</span> {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="mx-6 mt-4 p-4 bg-red-900/30 border border-red-700
                text-red-300 rounded-lg text-sm flex items-center gap-2">
        <span>❌</span> {{ session('error') }}
    </div>
@endif

@if(session('warning'))
    <div class="mx-6 mt-4 p-4 bg-yellow-900/30 border border-yellow-700
                text-yellow-300 rounded-lg text-sm flex items-center gap-2">
        <span>⚠️</span> {{ session('warning') }}
    </div>
@endif

@if($errors->any())
    <div class="mx-6 mt-4 p-4 bg-red-900/30 border border-red-700
                text-red-300 rounded-lg text-sm">
        <ul class="list-disc list-inside space-y-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif