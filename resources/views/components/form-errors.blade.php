{{-- Feature: Shared form recovery.
How it works: Announces server validation messages and marks their field names for accessible error associations. --}}
{{-- Shared forms: preserve entered values, announce errors, and identify fields for keyboard recovery. --}}
@if($errors->any())
    <div class="notice form-errors" role="alert" tabindex="-1" data-form-errors>
        <strong>Please check the following details.</strong>
        <ul>
            @foreach($errors->getMessages() as $field => $messages)
                <li id="error-{{ $field }}" data-error-field="{{ $field }}">{{ implode(' ', $messages) }}</li>
            @endforeach
        </ul>
    </div>
@endif
