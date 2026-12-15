@props(['variant' => 'launcher'])

@php
    $variant = in_array($variant, ['launcher', 'landing', 'surgicare', 'ansafe', 'angsmart', 'mdp', 'nurse'], true) ? $variant : 'launcher';

    $palettes = [
        'launcher' => [
            'capsulePrimary' => ['#6eb3f0', '#2f78c8', '#164a82'],
            'capsuleWhite' => ['#ffffff', '#f4f8fc', '#d8e6f4'],
            'capsuleSeam' => ['#1e5a9a', '#94a3b8'],
            'capsuleStroke' => '#1a5a9e',
            'capsuleShadow' => '#1e4a7a',
            'pillFace' => ['#a8d4f5', '#5ba3e0', '#2f78c8'],
            'pillEdge' => '#1a4d7a',
            'pillShadow' => '#1e4a7a',
            'pillGround' => '#2f78c8',
            'pillScoreStroke' => '#1a5f96',
            'pillScoreFill' => '#2a6a9e',
            'pillScoreLine' => '#1e5a8a',
        ],
        'landing' => [
            'capsulePrimary' => ['#7ec0f5', '#2f78c8', '#0e57ff'],
            'capsuleWhite' => ['#ffffff', '#f4f8fc', '#e8f2fc'],
            'capsuleSeam' => ['#1e5a9a', '#94a3b8'],
            'capsuleStroke' => '#1a5a9e',
            'capsuleShadow' => '#1e4a7a',
            'pillFace' => ['#b8ddf8', '#5ba3e0', '#2f78c8'],
            'pillEdge' => '#164a82',
            'pillShadow' => '#1e4a7a',
            'pillGround' => '#2f78c8',
            'pillScoreStroke' => '#1a5f96',
            'pillScoreFill' => '#2a6a9e',
            'pillScoreLine' => '#1e5a8a',
        ],
        'surgicare' => [
            'capsulePrimary' => ['#6EE7B7', '#10B981', '#047857'],
            'capsuleWhite' => ['#ffffff', '#f0fdf4', '#d1fae5'],
            'capsuleSeam' => ['#047857', '#94a3b8'],
            'capsuleStroke' => '#065f46',
            'capsuleShadow' => '#064e3b',
            'pillFace' => ['#a7f3d0', '#34d399', '#059669'],
            'pillEdge' => '#047857',
            'pillShadow' => '#064e3b',
            'pillGround' => '#059669',
            'pillScoreStroke' => '#047857',
            'pillScoreFill' => '#10b981',
            'pillScoreLine' => '#065f46',
        ],
        'ansafe' => [
            'capsulePrimary' => ['#ffcc80', '#FF9800', '#E65100'],
            'capsuleWhite' => ['#ffffff', '#fff8f0', '#ffe0b2'],
            'capsuleSeam' => ['#E65100', '#94a3b8'],
            'capsuleStroke' => '#bf360c',
            'capsuleShadow' => '#e65100',
            'pillFace' => ['#ffe0b2', '#ffb74d', '#FF9800'],
            'pillEdge' => '#E65100',
            'pillShadow' => '#bf360c',
            'pillGround' => '#FF9800',
            'pillScoreStroke' => '#F57C00',
            'pillScoreFill' => '#fb8c00',
            'pillScoreLine' => '#e65100',
        ],
        'angsmart' => [
            'capsulePrimary' => ['#81D4FA', '#29B6F6', '#0288D1'],
            'capsuleWhite' => ['#ffffff', '#f0f9ff', '#e1f5fe'],
            'capsuleSeam' => ['#0288D1', '#94a3b8'],
            'capsuleStroke' => '#0277bd',
            'capsuleShadow' => '#01579b',
            'pillFace' => ['#b3e5fc', '#4fc3f7', '#29b6f6'],
            'pillEdge' => '#0288D1',
            'pillShadow' => '#01579b',
            'pillGround' => '#29B6F6',
            'pillScoreStroke' => '#0277bd',
            'pillScoreFill' => '#039be5',
            'pillScoreLine' => '#0288d1',
        ],
        'mdp' => [
            'capsulePrimary' => ['#E1BEE7', '#9C27B0', '#7B1FA2'],
            'capsuleWhite' => ['#ffffff', '#fdf8fe', '#f3e5f5'],
            'capsuleSeam' => ['#7B1FA2', '#94a3b8'],
            'capsuleStroke' => '#6a1b9a',
            'capsuleShadow' => '#4a148c',
            'pillFace' => ['#e1bee7', '#ce93d8', '#ab47bc'],
            'pillEdge' => '#7B1FA2',
            'pillShadow' => '#4a148c',
            'pillGround' => '#9C27B0',
            'pillScoreStroke' => '#8e24aa',
            'pillScoreFill' => '#ab47bc',
            'pillScoreLine' => '#7b1fa2',
        ],
        'nurse' => [
            'capsulePrimary' => ['#e4e4e7', '#a1a1aa', '#52525b'],
            'capsuleWhite' => ['#ffffff', '#f4f4f5', '#e4e4e7'],
            'capsuleSeam' => ['#52525b', '#94a3b8'],
            'capsuleStroke' => '#3f3f46',
            'capsuleShadow' => '#27272a',
            'pillFace' => ['#d4d4d8', '#a1a1aa', '#71717a'],
            'pillEdge' => '#52525b',
            'pillShadow' => '#27272a',
            'pillGround' => '#52525b',
            'pillScoreStroke' => '#3f3f46',
            'pillScoreFill' => '#71717a',
            'pillScoreLine' => '#52525b',
        ],
    ];

    $colors = $palettes[$variant];
    $svgId = 'portalDecor'.$variant;
@endphp

{{-- Original decorative SVGs (no third-party assets). --}}
<div class="portal-background-decor portal-background-decor--{{ $variant }}" aria-hidden="true">
    <div class="portal-blue-motion portal-blue-motion--one"></div>
    <div class="portal-blue-motion portal-blue-motion--two"></div>
    <div class="portal-blue-motion portal-blue-motion--three"></div>

    {{-- Glossy two-tone capsule --}}
    <svg
        class="portal-decor-art portal-decor-art--capsule"
        viewBox="0 0 280 112"
        fill="none"
        xmlns="http://www.w3.org/2000/svg"
    >
        <defs>
            <linearGradient id="{{ $svgId }}CapsuleBlue" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" stop-color="{{ $colors['capsulePrimary'][0] }}" />
                <stop offset="38%" stop-color="{{ $colors['capsulePrimary'][1] }}" />
                <stop offset="100%" stop-color="{{ $colors['capsulePrimary'][2] }}" />
            </linearGradient>
            <linearGradient id="{{ $svgId }}CapsuleWhite" x1="0" y1="0" x2="0" y2="1">
                <stop offset="0%" stop-color="{{ $colors['capsuleWhite'][0] }}" />
                <stop offset="55%" stop-color="{{ $colors['capsuleWhite'][1] }}" />
                <stop offset="100%" stop-color="{{ $colors['capsuleWhite'][2] }}" />
            </linearGradient>
            <linearGradient id="{{ $svgId }}CapsuleSeam" x1="0" y1="0" x2="1" y2="0">
                <stop offset="0%" stop-color="{{ $colors['capsuleSeam'][0] }}" stop-opacity="0.35" />
                <stop offset="50%" stop-color="{{ $colors['capsuleSeam'][1] }}" stop-opacity="0.2" />
                <stop offset="100%" stop-color="#ffffff" stop-opacity="0" />
            </linearGradient>
            <clipPath id="{{ $svgId }}CapsuleLeft">
                <rect x="0" y="0" width="140" height="112" />
            </clipPath>
            <clipPath id="{{ $svgId }}CapsuleRight">
                <rect x="140" y="0" width="140" height="112" />
            </clipPath>
            <filter id="{{ $svgId }}CapsuleShadow" x="-15%" y="-30%" width="130%" height="160%">
                <feDropShadow dx="0" dy="10" stdDeviation="12" flood-color="{{ $colors['capsuleShadow'] }}" flood-opacity="0.22" />
            </filter>
        </defs>
        <g filter="url(#{{ $svgId }}CapsuleShadow)">
            <path
                d="M56 0h168a56 56 0 0 1 0 112H56a56 56 0 0 1 0-112z"
                fill="url(#{{ $svgId }}CapsuleBlue)"
                clip-path="url(#{{ $svgId }}CapsuleLeft)"
            />
            <path
                d="M56 0h168a56 56 0 0 1 0 112H56a56 56 0 0 1 0-112z"
                fill="url(#{{ $svgId }}CapsuleWhite)"
                clip-path="url(#{{ $svgId }}CapsuleRight)"
            />
            <rect x="136" y="8" width="8" height="96" rx="2" fill="url(#{{ $svgId }}CapsuleSeam)" />
            <ellipse cx="78" cy="34" rx="46" ry="14" fill="#fff" fill-opacity="0.42" />
            <ellipse cx="78" cy="30" rx="22" ry="6" fill="#fff" fill-opacity="0.55" />
            <ellipse cx="198" cy="38" rx="38" ry="10" fill="#fff" fill-opacity="0.35" />
            <path
                d="M56 0h168a56 56 0 0 1 0 112H56a56 56 0 0 1 0-112z"
                fill="none"
                stroke="{{ $colors['capsuleStroke'] }}"
                stroke-opacity="0.12"
                stroke-width="1.5"
            />
        </g>
    </svg>

    {{-- Round scored pill (tablet) --}}
    <svg
        class="portal-decor-art portal-decor-art--pill"
        viewBox="0 0 120 120"
        fill="none"
        xmlns="http://www.w3.org/2000/svg"
    >
        <defs>
            <radialGradient id="{{ $svgId }}PillFace" cx="42%" cy="32%" r="68%">
                <stop offset="0%" stop-color="{{ $colors['pillFace'][0] }}" />
                <stop offset="45%" stop-color="{{ $colors['pillFace'][1] }}" />
                <stop offset="100%" stop-color="{{ $colors['pillFace'][2] }}" />
            </radialGradient>
            <radialGradient id="{{ $svgId }}PillEdge" cx="50%" cy="50%" r="50%">
                <stop offset="78%" stop-color="{{ $colors['pillFace'][2] }}" stop-opacity="0" />
                <stop offset="100%" stop-color="{{ $colors['pillEdge'] }}" stop-opacity="0.45" />
            </radialGradient>
            <filter id="{{ $svgId }}PillShadow" x="-25%" y="-15%" width="150%" height="150%">
                <feDropShadow dx="0" dy="8" stdDeviation="10" flood-color="{{ $colors['pillShadow'] }}" flood-opacity="0.28" />
            </filter>
        </defs>
        <g filter="url(#{{ $svgId }}PillShadow)">
            <ellipse cx="60" cy="98" rx="44" ry="10" fill="{{ $colors['pillGround'] }}" fill-opacity="0.18" />
            <circle cx="60" cy="56" r="46" fill="url(#{{ $svgId }}PillFace)" />
            <circle cx="60" cy="56" r="46" fill="url(#{{ $svgId }}PillEdge)" />
            <ellipse cx="48" cy="40" rx="26" ry="10" fill="#fff" fill-opacity="0.5" />
            <path
                d="M60 30c-6 0-10 4.2-10 12.5v34.5c0 8.3 4 12.5 10 12.5s10-4.2 10-12.5V42.5C70 34.2 66 30 60 30z"
                fill="none"
                stroke="{{ $colors['pillScoreStroke'] }}"
                stroke-opacity="0.35"
                stroke-width="2.5"
            />
            <path
                d="M60 32c-4.5 0-7.5 3-7.5 9v38c0 6 3 9 7.5 9s7.5-3 7.5-9V41c0-6-3-9-7.5-9z"
                fill="{{ $colors['pillScoreFill'] }}"
                fill-opacity="0.12"
            />
            <ellipse cx="60" cy="56" rx="3" ry="22" fill="{{ $colors['pillScoreLine'] }}" fill-opacity="0.2" />
        </g>
    </svg>

</div>
