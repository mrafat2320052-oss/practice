{{-- Feature: Shared asset loading.
How it works: Loads fonts, shared styles, active-feature styles and declared feature scripts in order. --}}
{{-- Shared UI: Step 1 loads typography and tokens; Step 2 loads the active feature; Step 3 applies the theme. --}}
@include('components.fonts')
<link rel="stylesheet" href="<?= mmAsset('assets/css/shared/tokens.css') ?>">
<link rel="stylesheet" href="<?= mmAsset('assets/css/shared/application.css') ?>">
@foreach(array_merge(config('frontend.features.'.$feature.'.style_dependencies', []), [$feature]) as $styleFeature)
    <link rel="stylesheet" data-feature-style="{{ $styleFeature }}" href="<?= mmAsset('assets/css/features/'.$styleFeature.'/'.(config('frontend.features.'.$styleFeature.'.style_file') ?? $styleFeature).'.css') ?>">
@endforeach
<link rel="stylesheet" href="<?= mmAsset('assets/css/shared/theme.css') ?>">
<script src="<?= mmAsset('assets/js/shared/interface.js') ?>" defer></script>
@if(config('frontend.features.'.$feature.'.script'))
    <script data-feature-script="{{ $feature }}" src="<?= mmAsset('assets/js/features/'.$feature.'/'.(config('frontend.features.'.$feature.'.script_file') ?? $feature).'.js') ?>" defer></script>
@endif
