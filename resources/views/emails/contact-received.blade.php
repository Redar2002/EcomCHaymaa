<x-mail-layout :title="'Message de '.$contactMessage->name">
    <h1 style="font-family:Poppins,Helvetica,Arial,sans-serif;font-size:20px;margin:0 0 12px;">{{ $contactMessage->subject }}</h1>
    <p style="margin:0 0 4px;"><strong>De :</strong> {{ $contactMessage->name }} &lt;{{ $contactMessage->email }}&gt;</p>
    @if ($contactMessage->phone)
        <p style="margin:0 0 4px;"><strong>Téléphone :</strong> {{ $contactMessage->phone }}</p>
    @endif
    <div style="margin-top:16px;padding:16px;background:#FBF4EC;border-radius:12px;line-height:1.6;white-space:pre-line;">{{ $contactMessage->message }}</div>
</x-mail-layout>
