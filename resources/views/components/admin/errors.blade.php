@if ($errors->any())
    <div class="rounded border border-error/30 bg-error-container text-on-error-container px-4 py-3 font-body text-body-sm" role="alert">
        <p class="font-label text-label-md">Periksa kembali isian formulir:</p>
        <ul class="list-disc pl-5 mt-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
