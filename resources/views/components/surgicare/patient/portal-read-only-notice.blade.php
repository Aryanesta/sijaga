@php
    use App\Support\Hospital\PatientPortalWriteAccess;
@endphp

<p class="text-sm rounded-xl px-4 py-3 border border-amber-200/80 bg-amber-50/90 text-rs-text-secondary" role="status">
    {{ PatientPortalWriteAccess::readOnlyMessage() }}
</p>
