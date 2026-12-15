{{ $contactMessage->subject }}

De : {{ $contactMessage->name }} <{{ $contactMessage->email }}>
@if ($contactMessage->phone)
Téléphone : {{ $contactMessage->phone }}
@endif

{{ $contactMessage->message }}
