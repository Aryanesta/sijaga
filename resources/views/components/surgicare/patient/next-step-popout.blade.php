@props([
    'nextStep',
    'dismissUrl',
    'show' => true,
])

@php
    $continueUrl = ! ($nextStep['complete'] ?? false) ? route($nextStep['route']) : null;
    $welcomeAlertConfig = [
        'dismissUrl' => $dismissUrl,
        'title' => $nextStep['title'],
        'description' => $nextStep['description'],
        'continueUrl' => $continueUrl,
    ];
@endphp

@if ($show)
    <script type="application/json" id="surgicare-welcome-alert-config">@json($welcomeAlertConfig)</script>
@endif
