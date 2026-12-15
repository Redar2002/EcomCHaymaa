@props(['title' => null, 'preheader' => null])
@include('emails.layouts.html', ['slot' => $slot, 'title' => $title, 'preheader' => $preheader])
