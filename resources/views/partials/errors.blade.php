@if($errors->any())
    <div class="mb-4 rounded-lg border border-rose-300 bg-rose-50 p-4 text-rose-900 dark:border-rose-900 dark:bg-rose-950 dark:text-rose-100">
        <h3 class="mb-2 font-semibold">Please fix the following errors:</h3>
        <ul class="list-inside list-disc space-y-1 text-sm">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
